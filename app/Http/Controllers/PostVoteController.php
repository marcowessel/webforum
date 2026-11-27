<?php

namespace App\Http\Controllers;

use App\Actions\TogglePostVoteAction;
use App\Http\Requests\Forum\VotePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PostVoteController extends Controller
{
    public function __invoke(VotePostRequest $request, Post $post, TogglePostVoteAction $action): RedirectResponse
    {
        Gate::authorize('vote', $post);

        $value = $request->integer('value');
        $outcome = $action->execute($post, $request->user(), $value);

        $message = match ($outcome) {
            'removed' => 'Deine Rückmeldung wurde wieder zurückgenommen.',
            'added', 'switched' => $value === 1
                ? 'Vielen Dank! Du hast eine Kaffeetasse für diese Wortmeldung gehoben.'
                : 'Danke für deine ruhige Rückmeldung.',
        };

        return redirect()
            ->to(route('topics.show', $post->topic).'#post-'.$post->id)
            ->with('status', $message);
    }
}
