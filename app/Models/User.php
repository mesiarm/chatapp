<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon;

/**
 * A visitor of the chat, identified by the nick they picked.
 *
 * @property int $id
 * @property string $name
 * @property string $gender
 * @property string $country
 * @property Carbon|null $last_seen_at
 */
#[Fillable(['name', 'gender', 'country', 'last_seen_at'])]
#[Hidden(['email', 'password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    public const GENDERS = ['male', 'female', 'other'];

    /**
     * What other people in the chat may see.
     *
     * @return array{id: int, name: string, gender: string, country: string}
     */
    public function profile(): array
    {
        return $this->only(['id', 'name', 'gender', 'country']);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime'];
    }
}
