<?php

namespace App\Http\Resources;

use App\Models\PrivateMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PrivateMessage
 */
class PrivateMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recipient_id' => $this->recipient_id,
            'message' => $this->message,
            'created_at' => $this->created_at?->toJSON(),
            'user' => $this->sender->profile(),
        ];
    }
}
