<?php

namespace App\Http\Controllers;

use App\Actions\ToggleTopicVoteAction;
use App\Http\Requests\Forum\VotePostRequest;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class TopicVoteController extends Controller
{
    public function __invoke(VotePostRequest $request, Topic $topic, ToggleTopicVoteAction $action): RedirectResponse
    {
        Gate::authorize('vote', $topic);

        $value = $request->integer('value');
        $outcome = $action->execute($topic, $request->user(), $value);

        $message = match ($outcome) {
            'removed' => 'Deine Wertschätzung für diesen Plausch wurde wieder zurückgenommen.',
            'added', 'switched' => $value === 1
                ? '☕ Kaffeetasse gehoben! Vielen Dank für deine freundliche Wertschätzung.'
                : 'Danke für deine ruhige Rückmeldung.',
        };

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', $message);
    }
}
