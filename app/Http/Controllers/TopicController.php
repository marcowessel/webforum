<?php

namespace App\Http\Controllers;

use App\Http\Requests\Forum\StoreTopicRequest;
use App\Http\Requests\Forum\UpdateTopicRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Topic;
use App\Models\TopicVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function show(Request $request, Topic $topic): View
    {
        $topic->load(['category', 'user']);

        $posts = $topic->posts()
            ->with('user')
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(Post::PER_PAGE);

        // Reuse the already-loaded parent topic on each reply so PostPolicy checks
        // against `$post->topic->is_locked` never trigger N+1 queries during rendering.
        $posts->getCollection()->each->setRelation('topic', $topic);

        $topicUserVote = null;
        $userVotes = [];

        if ($request->user() !== null) {
            $topicUserVote = TopicVote::query()
                ->where('topic_id', $topic->id)
                ->where('user_id', $request->user()->id)
                ->value('value');

            // Batch-load the current member's votes for this page to avoid per-post queries.
            if ($posts->isNotEmpty()) {
                $userVotes = PostVote::query()
                    ->where('user_id', $request->user()->id)
                    ->whereIn('post_id', $posts->pluck('id'))
                    ->pluck('value', 'post_id')
                    ->all();
            }
        }

        return view('forum.thread', [
            'topic' => $topic,
            'posts' => $posts,
            'topicUserVote' => $topicUserVote,
            'userVotes' => $userVotes,
        ]);
    }

    public function store(StoreTopicRequest $request, ?Category $category = null): RedirectResponse
    {
        // Supports both table-scoped POST routes and the global "new topic" modal.
        $targetCategory = $category ?? Category::query()->findOrFail($request->integer('category_id'));

        // Append a short random suffix to guarantee slug uniqueness on duplicate titles
        // and fall back when titles contain only characters stripped by Str::slug().
        $title = $request->string('title')->trim()->toString();
        $slugBase = Str::slug($title);
        $slug = ($slugBase !== '' ? $slugBase : 'plausch').'-'.Str::lower(Str::random(6));

        $topic = Topic::query()->create([
            'category_id' => $targetCategory->id,
            'user_id' => $request->user()->id,
            'title' => $title,
            'slug' => $slug,
            'body' => $request->string('body')->trim()->toString(),
            'last_activity_at' => now(),
        ]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', 'Deine neue Plauschrunde liegt jetzt auf dem Tisch!');
    }

    public function update(UpdateTopicRequest $request, Topic $topic): RedirectResponse
    {
        Gate::authorize('update', $topic);

        // Keep the existing slug stable so bookmarks and shared thread links never break on title edits.
        $topic->update([
            'title' => $request->string('title')->trim()->toString(),
            'body' => $request->string('body')->trim()->toString(),
        ]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('status', 'Deine Plauschrunde wurde ausgebessert.');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        Gate::authorize('delete', $topic);

        $category = $topic->category;
        $topic->delete();

        return redirect()
            ->route('tables.show', $category)
            ->with('status', 'Die Plauschrunde wurde vom Tisch genommen.');
    }
}
