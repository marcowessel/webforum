<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->string('q')->trim()->toString();
        $sort = Topic::normalizeSort($request->string('sort')->toString());

        // Short-circuit empty queries with `1 = 0` so the view still receives an empty
        // LengthAwarePaginator without dumping every topic on an unsubmitted search page.
        $topics = Topic::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($subQuery) use ($query): void {
                    $subQuery->where('title', 'like', "%{$query}%")
                        ->orWhere('body', 'like', "%{$query}%")
                        ->orWhereHas('posts', function ($postQuery) use ($query): void {
                            $postQuery->where('body', 'like', "%{$query}%");
                        });
                });
            }, fn ($builder) => $builder->whereRaw('1 = 0'))
            ->with(['user', 'category'])
            ->withCount('posts')
            ->orderedByFilter($sort)
            ->paginate(Topic::PER_PAGE)
            ->withQueryString();

        return view('forum.search', [
            'query' => $query,
            'sort' => $sort,
            'topics' => $topics,
        ]);
    }
}
