<?php

use App\Models\ChatRoom;
use App\Models\User;
use App\Support\ChatChannel;
use Illuminate\Support\Facades\Broadcast;

// everybody who currently has the chat open
Broadcast::channel(ChatChannel::name('online'), fn (User $user) => $user->profile());

Broadcast::channel(ChatChannel::name('chat.{room}'), function (User $user, ChatRoom $room) {
    return $user->can('view', $room) ? $user->profile() : null;
});

// private messages: only the addressee may listen
Broadcast::channel(ChatChannel::name('inbox.{id}'), fn (User $user, int $id) => $user->id === $id);
