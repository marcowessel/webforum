<?php

namespace App\Models;

use App\Models\Concerns\HasAuthorPresentation;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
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

    /**
     * Number of replies rendered per thread page so long discussions stay readable
     * without interrupting reading flow after only a few replies.
     */
    public const int PER_PAGE = 15;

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
     * Calculate which pagination page of the parent thread displays this reply,
     * matching TopicController's deterministic `created_at ASC, id ASC` ordering.
     */
    public function pageNumberInTopic(): int
    {
        $position = self::query()
            ->where('topic_id', $this->topic_id)
            ->where(function (Builder $query): void {
                $query->where('created_at', '<', $this->created_at)
                    ->orWhere(function (Builder $tie): void {
                        $tie->where('created_at', $this->created_at)
                            ->where('id', '<=', $this->id);
                    });
            })
            ->count();

        return max(1, (int) ceil($position / self::PER_PAGE));
    }

    /**
     * Build the direct thread URL pointing to this reply, preserving `?page=N` on page 2+.
     */
    public function threadUrl(?Topic $topic = null): string
    {
        $parentTopic = $topic ?? $this->topic;
        $page = $this->pageNumberInTopic();
        $parameters = $page > 1 ? ['topic' => $parentTopic, 'page' => $page] : $parentTopic;

        return route('topics.show', $parameters).'#post-'.$this->id;
    }
}
