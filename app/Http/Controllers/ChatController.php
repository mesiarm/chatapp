<?php

namespace App\Http\Controllers;

use App\Events\NewChatMessage;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private const PER_PAGE = 50;

    public function rooms()
    {
        return ChatRoom::all();
    }

    /**
     * Newest messages first. Pass "before" (a message id) to get older ones.
     */
    public function messages(ChatRoom $room, Request $request)
    {
        $request->validate(['before' => ['nullable', 'integer']]);

        $messages = $room->messages()
            ->with('user')
            ->when($request->query('before'), fn ($query, $before) => $query->where('id', '<', $before))
            ->orderByDesc('id')
            ->limit(self::PER_PAGE + 1)
            ->get();

        return [
            'data' => $messages->take(self::PER_PAGE)->map->toChatArray()->values(),
            'has_more' => $messages->count() > self::PER_PAGE,
        ];
    }

    public function sendMessage(ChatRoom $room, Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:' . ChatMessage::MAX_LENGTH],
        ]);

        $message = new ChatMessage($data);
        $message->user_id = $request->user()->id;
        $message->chat_room_id = $room->id;
        $message->save();

        broadcast(new NewChatMessage($message))->toOthers();

        return response()->json($message->toChatArray(), 201);
    }
}
