<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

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
    use HasFactory;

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

    /**
     * Fall back to a neutral label when `user_id` is null after DSGVO account deletion
     * so thread context stays intact without retaining personal data.
     */
    public function authorDisplayName(): string
    {
        return $this->user?->name ?? 'Ehemaliges Stübchen-Mitglied';
    }

    /**
     * Derive two-letter avatar initials, falling back to a neutral symbol for
     * anonymized (`null`) authors or unparsable names.
     */
    public function authorInitials(): string
    {
        if ($this->user === null) {
            return '🕊️';
        }

        $parts = preg_split('/[\s_]+/', trim($this->user->name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'SM';
    }
}
