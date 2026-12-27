<?php

namespace App\Policies;

use App\Models\ChatRoom;
use App\Models\User;

class ChatRoomPolicy
{
    /**
     * Every signed in user may read and write in every room for now.
     * Private rooms would be restricted here.
     */
    public function view(User $user, ChatRoom $room): bool
    {
        return true;
    }
}
