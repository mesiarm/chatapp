<?php

namespace App\Support;

/**
 * Local and production may share one Pusher app, and both number their users
 * from 1, so every channel carries the environment in its name.
 */
class ChatChannel
{
    public static function name(string $channel): string
    {
        return app()->environment().'.'.$channel;
    }
}
