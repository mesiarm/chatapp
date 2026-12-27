<?php

namespace App\Http\Controllers;

use App\Events\NewChatMessage;
use App\Http\Requests\StoreChatMessageRequest;
use App\Http\Resources\ChatMessageResource;
use App\Models\ChatRoom;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChatMessageController extends Controller
{
    /**
     * Newest messages first, older ones are reached with the cursor.
     */
    public function index(ChatRoom $room): AnonymousResourceCollection
    {
        return ChatMessageResource::collection(
            $room->messages()->with('user')->latest('id')->cursorPaginate(50),
        );
    }

    public function store(StoreChatMessageRequest $request, ChatRoom $room): ChatMessageResource
    {
        $message = $room->messages()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        broadcast(new NewChatMessage($message))->toOthers();

        return new ChatMessageResource($message);
    }
}
