<?php

namespace App\Http\Controllers;

use App\Events\NewChatMessage;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function rooms()
    {
        return ChatRoom::all();
    }

    public function messages(ChatRoom $room)
    {
        return ChatMessage::query()
            ->where('chat_room_id', $room->id)
            ->with('user')
            ->orderByDesc('created_at')
            ->get();
    }

    public function sendMessage(ChatRoom $room, Request $request)
    {
        $message = new ChatMessage([
            'message' => $request->message,
        ]);
        $message->user_id = Auth::id();
        $message->chat_room_id = $room->id;
        $message->save();
        broadcast(new NewChatMessage($message))->toOthers();
        return $message;
    }

}
