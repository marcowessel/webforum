<?php

namespace App\Models;

use App\Models\Concerns\HasAuthorPresentation;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a reply ("Wortmeldung") inside a topic thread.
 *
 * Caches both net `score` and raw `helpful_count` upvotes so the vertical voting
 * capsule can display separate "Kaffeetasse" (+1) and "Passt weniger" (-1 via
 * `helpful_count - score`) totals without per-reply aggregate queries.
 */
#[Fillable(['topic_id', 'user_id', 'body', 'score', 'helpful_count'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasAuthorPresentation, HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'helpful_count' => 'integer',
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

    /** @return HasMany<PostVote, $this> */
    public function votes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }
}
