<?php

namespace App\Policies;

use App\Models\Topic;
use App\Models\User;

/**
 * Authorization rules for forum threads ("Plauschrunden").
 *
 * Locking a topic into the "Erinnerungsalbum" (`is_locked`) freezes replies and
 * author edits/deletions for regular members so archived conversations stay intact,
 * while staff ("Gute Seele" / admins) retain override access for moderation.
 */
class TopicPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function reply(User $user, Topic $topic): bool
    {
        return ! $topic->is_locked;
    }

    public function vote(User $user, Topic $topic): bool
    {
        return ! $topic->is_locked;
    }

    public function update(User $user, Topic $topic): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $topic->user_id === $user->id && ! $topic->is_locked;
    }

    public function delete(User $user, Topic $topic): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $topic->user_id === $user->id && ! $topic->is_locked;
    }

    public function pin(User $user, Topic $topic): bool
    {
        return $user->isStaff();
    }

    public function lock(User $user, Topic $topic): bool
    {
        return $user->isStaff() && ! $topic->is_locked;
    }

    public function unlock(User $user, Topic $topic): bool
    {
        return $user->isAdmin() && $topic->is_locked;
    }
}
