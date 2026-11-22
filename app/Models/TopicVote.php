<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Records a member's vote (`+1` "Kaffeetasse", `-1` "Passt weniger") on a topic opening post.
 *
 * Kept separate from PostVote for strict foreign-key integrity and unique
 * `(topic_id, user_id)` constraints; cached net totals live on `topics.score`.
 */
#[Fillable(['topic_id', 'user_id', 'value'])]
class TopicVote extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'value' => 'integer',
        ];
    }

    /** @return BelongsTo<Topic, $this> */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
