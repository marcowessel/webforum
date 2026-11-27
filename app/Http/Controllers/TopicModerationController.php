<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Handles staff moderation actions on threads: toggling "Herzensplausch" (`is_pinned`)
 * and archiving/reopening threads in the "Erinnerungsalbum" (`is_locked`).
 *
 * `is_pinned` and `is_locked` are intentionally orthogonal so archived threads can
 * remain highlighted as "Herzensplausch". Archiving is one-way for moderators;
 * only admins may unlock archived threads.
 */
class TopicModerationController extends Controller
{
    public function togglePin(Topic $topic): RedirectResponse
    {
        Gate::authorize('pin', $topic);

        $isPinned = ! $topic->is_pinned;
        $topic->update(['is_pinned' => $isPinned]);

        $status = $isPinned
            ? '💛 Diese Plauschrunde liegt jetzt als Herzensplausch oben auf dem Tisch.'
            : ($topic->is_locked
                ? 'Der Herzensplausch-Hinweis wurde gelöst. Die Runde bleibt im Erinnerungsalbum.'
                : 'Der Herzensplausch-Hinweis wurde gelöst. Die Runde liegt wieder bei den aktuellen Pläuschen.');

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', $status);
    }

    public function lock(Topic $topic): RedirectResponse
    {
        Gate::authorize('lock', $topic);

        $topic->update(['is_locked' => true]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', '📚 Diese Plauschrunde liegt jetzt sicher im Erinnerungsalbum.');
    }

    public function unlock(Topic $topic): RedirectResponse
    {
        Gate::authorize('unlock', $topic);

        $topic->update(['is_locked' => false]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', '🔓 Die Plauschrunde wurde aus dem Erinnerungsalbum geholt und ist wieder offen.');
    }
}
