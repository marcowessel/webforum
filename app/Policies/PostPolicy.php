<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

/**
 * Authorization rules for topic replies ("Wortmeldungen").
 *
 * Once a parent topic is archived in the "Erinnerungsalbum" (`is_locked`),
 * regular authors can no longer edit or delete their replies, preserving thread
 * integrity while staff ("Gute Seele" / admins) keep full moderation rights.
 */
class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $post->user_id === $user->id && ! $post->topic->is_locked;
    }

    public function delete(User $user, Post $post): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $post->user_id === $user->id && ! $post->topic->is_locked;
    }

    public function vote(User $user, Post $post): bool
    {
        return ! $post->topic->is_locked;
    }
}
