<?php

namespace App\Models;

use App\Models\ChatMessage as ChatMessageAlias;
use Barryvdh\LaravelIdeHelper\Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as CollectionAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon as CarbonAlias;

/**
 * App\Models\ChatRoom
 *
 * @property int $id
 * @property string $name
 * @property CarbonAlias|null $created_at
 * @property CarbonAlias|null $updated_at
 * @property-read CollectionAlias|ChatMessageAlias[] $messages
 * @property-read int|null $messages_count
 * @method static Builder|ChatRoom newModelQuery()
 * @method static Builder|ChatRoom newQuery()
 * @method static Builder|ChatRoom query()
 * @method static Builder|ChatRoom whereCreatedAt($value)
 * @method static Builder|ChatRoom whereId($value)
 * @method static Builder|ChatRoom whereName($value)
 * @method static Builder|ChatRoom whereUpdatedAt($value)
 * @mixin Eloquent
 */
class ChatRoom extends Model
{
    use HasFactory;

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }
}
