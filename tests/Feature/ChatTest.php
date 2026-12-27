<?php

namespace Tests\Feature;

use App\Events\NewChatMessage;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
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
        $this->room = ChatRoom::query()->forceCreate(['name' => 'Tech talks']);
    }

    public function test_guest_cannot_read_messages()
    {
        $this->getJson("/chat/room/{$this->room->id}/messages")->assertUnauthorized();
    }

    public function test_messages_do_not_expose_email()
    {
        $this->createMessage('Hello');

        $this->actingAs($this->user)
            ->getJson("/chat/room/{$this->room->id}/messages")
            ->assertOk()
            ->assertJsonPath('data.0.message', 'Hello')
            ->assertJsonPath('data.0.user', ['id' => $this->user->id, 'name' => $this->user->name])
            ->assertDontSee($this->user->email);
    }

    public function test_messages_are_paginated_newest_first()
    {
        $ids = collect(range(1, 51))->map(fn ($i) => $this->createMessage("Message $i")->id);

        $this->actingAs($this->user)
            ->getJson("/chat/room/{$this->room->id}/messages")
            ->assertJsonCount(50, 'data')
            ->assertJsonPath('data.0.id', $ids->last())
            ->assertJsonPath('has_more', true);

        $this->getJson("/chat/room/{$this->room->id}/messages?before={$ids[1]}")
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ids->first())
            ->assertJsonPath('has_more', false);
    }

    public function test_message_is_stored_and_broadcast_without_email()
    {
        Event::fake([NewChatMessage::class]);

        $this->actingAs($this->user)
            ->postJson("/chat/room/{$this->room->id}/message", ['message' => 'Hi'])
            ->assertCreated()
            ->assertJsonPath('message', 'Hi')
            ->assertDontSee($this->user->email);

        $this->assertDatabaseHas('chat_messages', ['message' => 'Hi', 'user_id' => $this->user->id]);

        Event::assertDispatched(NewChatMessage::class, function (NewChatMessage $event) {
            return $event->broadcastWith()['message']['user'] === ['id' => $this->user->id, 'name' => $this->user->name];
        });
    }

    public function test_invalid_message_is_rejected()
    {
        $this->actingAs($this->user);

        foreach (['', '   ', str_repeat('a', ChatMessage::MAX_LENGTH + 1)] as $text) {
            $this->postJson("/chat/room/{$this->room->id}/message", ['message' => $text])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('message');
        }

        $this->assertDatabaseCount('chat_messages', 0);
    }

    private function createMessage(string $text): ChatMessage
    {
        $message = new ChatMessage(['message' => $text]);
        $message->user_id = $this->user->id;
        $message->chat_room_id = $this->room->id;
        $message->save();

        return $message;
    }
}
