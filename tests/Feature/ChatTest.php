<?php

namespace Tests\Feature;

use App\Events\NewChatMessage;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private ChatRoom $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->room = ChatRoom::factory()->create();
    }

    public function test_guest_cannot_use_the_chat(): void
    {
        $this->get(route('chat'))->assertRedirect(route('home'));
        $this->getJson(route('chat.messages.index', $this->room))->assertUnauthorized();
        $this->postJson(route('chat.messages.store', $this->room), ['message' => 'Hi'])->assertUnauthorized();
    }

    public function test_chat_page_lists_rooms(): void
    {
        $this->actingAs($this->user)
            ->get(route('chat'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Chat')
                ->has('rooms', 1)
                ->where('rooms.0.name', $this->room->name));
    }

    public function test_messages_expose_only_the_public_profile(): void
    {
        ChatMessage::factory()->for($this->room, 'room')->for($this->user)->create(['message' => 'Hello']);

        $this->actingAs($this->user)
            ->getJson(route('chat.messages.index', $this->room))
            ->assertOk()
            ->assertJsonPath('data.0.message', 'Hello')
            ->assertJsonPath('data.0.user', $this->user->profile())
            ->assertJsonMissingPath('data.0.user.email');
    }

    public function test_messages_are_paginated_newest_first(): void
    {
        $messages = ChatMessage::factory(51)->for($this->room, 'room')->for($this->user)->create();

        $cursor = $this->actingAs($this->user)
            ->getJson(route('chat.messages.index', $this->room))
            ->assertJsonCount(50, 'data')
            ->assertJsonPath('data.0.id', $messages->last()->id)
            ->json('meta.next_cursor');

        $this->getJson(route('chat.messages.index', ['room' => $this->room, 'cursor' => $cursor]))
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $messages->first()->id)
            ->assertJsonPath('meta.next_cursor', null);
    }

    public function test_message_is_stored_and_broadcast(): void
    {
        Event::fake([NewChatMessage::class]);

        $this->actingAs($this->user)
            ->postJson(route('chat.messages.store', $this->room), ['message' => 'Hi'])
            ->assertCreated()
            ->assertJsonPath('data.message', 'Hi')
            ->assertJsonMissingPath('data.user.email');

        $this->assertDatabaseHas('chat_messages', ['message' => 'Hi', 'user_id' => $this->user->id]);

        Event::assertDispatched(
            NewChatMessage::class,
            fn (NewChatMessage $event) => $event->broadcastWith()['message']['user']
                === $this->user->profile(),
        );
    }

    public function test_invalid_message_is_rejected(): void
    {
        $this->actingAs($this->user);

        foreach (['', '   ', str_repeat('a', ChatMessage::MAX_LENGTH + 1)] as $text) {
            $this->postJson(route('chat.messages.store', $this->room), ['message' => $text])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('message');
        }

        $this->assertDatabaseCount('chat_messages', 0);
    }
}
