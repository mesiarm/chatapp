<?php

namespace App\Events;

use App\Http\Resources\PrivateMessageResource;
use App\Models\PrivateMessage;
use App\Support\ChatChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewPrivateMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PrivateMessage $privateMessage) {}

    /**
     * The recipient, and the sender's other open tabs.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(ChatChannel::name("inbox.{$this->privateMessage->recipient_id}")),
            new PrivateChannel(ChatChannel::name("inbox.{$this->privateMessage->sender_id}")),
        ];
    }

    public function broadcastAs(): string
    {
        return 'private.sent';
    }

    /**
     * @return array{message: array<string, mixed>}
     */
    public function broadcastWith(): array
    {
        return ['message' => (new PrivateMessageResource($this->privateMessage))->resolve()];
    }
}
