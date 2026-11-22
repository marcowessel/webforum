<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Records a member's vote (`+1` "Kaffeetasse", `-1` "Passt weniger") on a reply.
 *
 * Kept separate from TopicVote instead of a polymorphic table to enforce strict
 * foreign keys and unique `(post_id, user_id)` constraints directly in SQLite.
 */
#[Fillable(['post_id', 'user_id', 'value'])]
class PostVote extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'value' => 'integer',
        ];
    }

    /** @return BelongsTo<Post, $this> */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
