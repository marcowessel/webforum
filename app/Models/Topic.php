<?php

namespace App\Models;

use App\Models\Concerns\HasAuthorPresentation;
use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    use HasAuthorPresentation, HasFactory;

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
     * Canonical sort keys and UI labels shared across table and search views.
     *
     * @return array<string, string>
     */
    public static function sortLabels(): array
    {
        return [
            'recommended' => '☕ Nach Wertschätzung',
            'newest' => '🌱 Neueste zuerst',
            'oldest' => '🕰️ Älteste zuerst',
            'controversial' => '🪑 Nach Gegenstimmen',
        ];
    }

    /**
     * Plain-language tooltip descriptions for each sort option (aligned with MICROCOPY.md).
     *
     * @return array<string, string>
     */
    public static function sortDescriptions(): array
    {
        return [
            'recommended' => 'Zeigt besonders geschätzte Plauschrunden mit vielen gehobenen Kaffeetassen ganz oben an; Gegenstimmen rutschen sanft nach unten.',
            'newest' => 'Zeigt die allerneuesten Plauschrunden ganz oben an.',
            'oldest' => 'Sortiert wie in einem Buch – vom ältesten Plausch am Anfang bis zum neuesten am Ende.',
            'controversial' => 'Sortiert genau umgekehrt zur Wertschätzung – Plauschrunden mit vielen „Passt weniger“-Stimmen stehen ganz oben.',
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
     * Apply one of the forum sort filters; "controversial" ("Nach Gegenstimmen")
     * mirrors "recommended" by ordering from lowest score (most downvotes) up to
     * highest score, breaking ties by recent activity.
     *
     * @param  Builder<Topic>  $query
     * @return Builder<Topic>
     */
    public function scopeOrderedByFilter(Builder $query, string $sort): Builder
    {
        return match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'newest' => $query->orderByDesc('created_at'),
            'controversial' => $query->orderBy('score')->orderByDesc('last_activity_at'),
            default => $query->orderByDesc('score')->orderByDesc('last_activity_at'),
        };
    }
}
