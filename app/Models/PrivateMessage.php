<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $sender_id
 * @property int $recipient_id
 * @property string $message
 * @property Carbon|null $created_at
 * @property-read User $sender
 */
#[Fillable(['sender_id', 'recipient_id', 'message'])]
class PrivateMessage extends Model
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Messages of one conversation, in both directions.
     *
     * @return Builder<PrivateMessage>
     */
    public static function between(User $one, User $other): Builder
    {
        return self::query()->where(function (Builder $query) use ($one, $other) {
            $query->where(['sender_id' => $one->id, 'recipient_id' => $other->id])
                ->orWhere(fn (Builder $q) => $q->where(['sender_id' => $other->id, 'recipient_id' => $one->id]));
        });
    }
}
