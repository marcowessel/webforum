<?php

namespace App\Models;

use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Represents a forum thread ("Plauschrunde") and its opening post body.
 *
 * Dual boolean flags map threads to three table sections: active threads
 * (default), highlighted "Herzenspläusche" (`is_pinned`), and read-only
 * archived threads in the "Erinnerungsalbum" (`is_locked`).
 */
#[Fillable([
    'category_id',
    'user_id',
    'title',
    'slug',
    'body',
    'is_pinned',
    'is_locked',
    'score',
    'last_activity_at',
])]
class Topic extends Model
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory;

    /**
     * Balanced page size for senior-friendly scanning with large typography (21–28 px)
     * while avoiding excessive page turns in simple prev/next pagination.
     */
    public const int PER_PAGE = 8;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
            'score' => 'integer',
            'last_activity_at' => 'datetime',
        ];
    }

    /**
     * Bind routes by slug so thread URLs stay readable and avoid exposing raw IDs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Post, $this> */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** @return HasMany<TopicVote, $this> */
    public function votes(): HasMany
    {
        return $this->hasMany(TopicVote::class);
    }

    /**
     * Fall back to a neutral label when `user_id` is null after DSGVO account deletion
     * so existing threads stay readable without retaining personal data.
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

    /**
     * Canonical sort keys and UI labels shared across table and search views.
     *
     * @return array<string, string>
     */
    public static function sortLabels(): array
    {
        return [
            'recommended' => '✨ Nach Wertschätzung',
            'newest' => '🌱 Neueste zuerst',
            'oldest' => '🕰️ Älteste zuerst',
            'controversial' => '⚖️ Geteilte Meinungen',
        ];
    }

    /**
     * Guard against invalid query parameters by falling back to the default sort key.
     */
    public static function normalizeSort(?string $sort): string
    {
        if ($sort !== null && array_key_exists($sort, self::sortLabels())) {
            return $sort;
        }

        return 'recommended';
    }

    /**
     * Apply one of the forum sort filters; "controversial" surfaces threads whose
     * net score sits closest to zero, breaking ties by recent activity.
     *
     * @param  Builder<Topic>  $query
     * @return Builder<Topic>
     */
    public function scopeOrderedByFilter(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'newest' => $query->orderByDesc('created_at'),
            'controversial' => $query->orderByRaw('ABS(score) ASC')->orderByDesc('last_activity_at'),
            default => $query->orderByDesc('score')->orderByDesc('last_activity_at'),
        };
    }
}
