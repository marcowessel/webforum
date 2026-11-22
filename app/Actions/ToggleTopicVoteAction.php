<?php

namespace App\Actions;

use App\Models\Topic;
use App\Models\TopicVote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Toggles or flips a member's vote (+1 "Kaffeetasse", -1 "Passt weniger") on a topic's opening post.
 *
 * Unlike replies, topic opening posts only display net `score` in the UI, so the
 * cached column is adjusted incrementally (`±1` on add/remove, `±2` on flip).
 */
class ToggleTopicVoteAction
{
    /** @return 'added'|'switched'|'removed' */
    public function execute(Topic $topic, User $user, int $value): string
    {
        return DB::transaction(function () use ($topic, $user, $value): string {
            $existing = TopicVote::query()
                ->where('topic_id', $topic->id)
                ->where('user_id', $user->id)
                ->first();

            $delta = 0;

            if ($existing === null) {
                TopicVote::query()->create([
                    'topic_id' => $topic->id,
                    'user_id' => $user->id,
                    'value' => $value,
                ]);
                $delta = $value;
                $outcome = 'added';
            } elseif ($existing->value === $value) {
                $existing->delete();
                $delta = -$value;
                $outcome = 'removed';
            } else {
                $existing->update(['value' => $value]);
                $delta = $value * 2;
                $outcome = 'switched';
            }

            $topic->increment('score', $delta);

            return $outcome;
        });
    }
}
