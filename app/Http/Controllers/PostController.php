<?php

namespace App\Http\Controllers;

use App\Http\Requests\Forum\StorePostRequest;
use App\Http\Requests\Forum\UpdatePostRequest;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function store(StorePostRequest $request, Topic $topic): RedirectResponse
    {
        Gate::authorize('reply', $topic);

        $post = $topic->posts()->create([
            'user_id' => $request->user()->id,
            'body' => $request->string('body')->trim()->toString(),
        ]);

        // Keep `last_activity_at` current for Category::latestTopic() and topic sort tie-breaking.
        $topic->update(['last_activity_at' => now()]);

        return redirect()
            ->to(route('topics.show', $topic).'#post-'.$post->id)
            ->with('status', 'Deine Wortmeldung liegt jetzt auf dem Tisch!');
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $post->update([
            'body' => $request->string('body')->trim()->toString(),
        ]);

        return redirect()
            ->to(route('topics.show', $post->topic).'#post-'.$post->id)
            ->with('status', 'Deine Wortmeldung wurde ausgebessert.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $topic = $post->topic;
        $post->delete();

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', 'Die Wortmeldung wurde wieder vom Tisch genommen.');
    }
}
