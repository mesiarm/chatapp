<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Support\ChatChannel;
use Inertia\Inertia;
use Inertia\Response;

class ChatController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Chat', [
            'rooms' => ChatRoom::query()->orderBy('id')->get(['id', 'name']),
            'channelPrefix' => ChatChannel::name(''),
        ]);
    }
}
