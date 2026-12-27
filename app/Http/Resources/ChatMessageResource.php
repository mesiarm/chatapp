<?php

namespace App\Http\Resources;

use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The only shape of a message that is allowed to leave the server.
 * Never serialize the whole user, other people must not see e-mails.
 *
 * @mixin ChatMessage
 */
class ChatMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'chat_room_id' => $this->chat_room_id,
            'message' => $this->message,
            'created_at' => $this->created_at?->toJSON(),
            'user' => $this->user->profile(),
        ];
    }
}
