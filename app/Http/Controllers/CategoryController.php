<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Request $request, Category $category): View
    {
        $sort = Topic::normalizeSort($request->string('sort')->toString());

        $section = $request->string('bereich')->toString();
        if (! in_array($section, ['aktuell', 'herzen', 'album'], true)) {
            $section = 'aktuell';
        }

        $category->loadCount(['topics', 'posts']);

        // `is_pinned` (highlight) and `is_locked` (read-only archive) are orthogonal so an
        // archived "Herzensplausch" appears in both sections; distinct page params keep
        // pagination state independent across all three table sections.
        $pinnedTopics = $category->topics()
            ->where('is_pinned', true)
            ->with('user')
            ->withCount('posts')
            ->orderedByFilter($sort)
            ->paginate(Topic::PER_PAGE, ['*'], 'herzen_page')
            ->withQueryString();

        $activeTopics = $category->topics()
            ->where('is_pinned', false)
            ->where('is_locked', false)
            ->with('user')
            ->withCount('posts')
            ->orderedByFilter($sort)
            ->paginate(Topic::PER_PAGE, ['*'], 'aktuell_page')
            ->withQueryString();

        $archivedTopics = $category->topics()
            ->where('is_locked', true)
            ->with('user')
            ->withCount('posts')
            ->orderedByFilter($sort)
            ->paginate(Topic::PER_PAGE, ['*'], 'album_page')
            ->withQueryString();

        return view('forum.table', [
            'category' => $category,
            'sort' => $sort,
            'section' => $section,
            'pinnedTopics' => $pinnedTopics,
            'activeTopics' => $activeTopics,
            'archivedTopics' => $archivedTopics,
        ]);
    }
}
