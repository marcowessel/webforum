<?php

namespace App\Actions;

use App\Models\Post;
use App\Models\PostVote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Toggles or flips a member's reply vote (+1 "Kaffeetasse", -1 "Passt weniger").
 *
 * Recomputes both cached `score` and `helpful_count` from `post_votes` inside a
 * transaction so separate upvote/downvote counters in the UI stay drift-free.
 */
class TogglePostVoteAction
{
    /** @return 'added'|'switched'|'removed' */
    public function execute(Post $post, User $user, int $value): string
    {
        return DB::transaction(function () use ($post, $user, $value): string {
            $existing = PostVote::query()
                ->where('post_id', $post->id)
                ->where('user_id', $user->id)
                ->first();

            if ($existing === null) {
                PostVote::query()->create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'value' => $value,
                ]);
                $outcome = 'added';
            } elseif ($existing->value === $value) {
                $existing->delete();
                $outcome = 'removed';
            } else {
                $existing->update(['value' => $value]);
                $outcome = 'switched';
            }

            $score = (int) PostVote::query()
                ->where('post_id', $post->id)
                ->sum('value');

            $helpfulCount = PostVote::query()
                ->where('post_id', $post->id)
                ->where('value', 1)
                ->count();

            $post->update([
                'score' => $score,
                'helpful_count' => $helpfulCount,
            ]);

            return $outcome;
        });
    }
}
