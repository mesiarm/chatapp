<?php

namespace Database\Seeders;

use App\Models\ChatRoom;
use Illuminate\Database\Seeder;

class ChatRoomSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Tech talks', 'Relationships'] as $name) {
            ChatRoom::query()->firstOrCreate(['name' => $name]);
        }
    }
}
