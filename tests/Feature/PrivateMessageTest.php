<?php

namespace Tests\Feature;

use App\Events\NewPrivateMessage;
use App\Models\PrivateMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PrivateMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_reaches_only_the_two_of_them(): void
    {
        Event::fake([NewPrivateMessage::class]);
        [$anna, $boris, $cyril] = User::factory(3)->create();

        $this->actingAs($anna)
            ->postJson(route('chat.private.store', $boris), ['message' => 'tajné'])
            ->assertCreated()
            ->assertJsonPath('data.user.id', $anna->id);

        $this->actingAs($boris)
            ->getJson(route('chat.private.index', $anna))
            ->assertJsonPath('data.0.message', 'tajné');

        $this->actingAs($cyril)
            ->getJson(route('chat.private.index', $anna))
            ->assertJsonCount(0, 'data');
        $this->getJson(route('chat.private.index', $boris))->assertJsonCount(0, 'data');

        Event::assertDispatched(NewPrivateMessage::class, function (NewPrivateMessage $event) use ($anna, $boris) {
            return collect($event->broadcastOn())->map->name->all() === [
                "private-testing.inbox.{$boris->id}",
                "private-testing.inbox.{$anna->id}",
            ];
        });
    }

    public function test_cannot_write_to_self_or_to_somebody_who_left(): void
    {
        $me = User::factory()->create();
        $gone = User::factory()->create(['last_seen_at' => null]);

        $this->actingAs($me);
        $this->postJson(route('chat.private.store', $me), ['message' => 'x'])->assertUnprocessable();
        $this->postJson(route('chat.private.store', $gone), ['message' => 'x'])->assertUnprocessable();

        $this->assertSame(0, PrivateMessage::count());
    }

    public function test_guest_cannot_read_private_messages(): void
    {
        $this->getJson(route('chat.private.index', User::factory()->create()))->assertUnauthorized();
    }
}
