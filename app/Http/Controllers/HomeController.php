<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->withCount(['topics', 'posts'])
            ->with('latestTopic.user')
            ->orderBy('sort_order')
            ->get();

        return view('forum.home', [
            'categories' => $categories,
        ]);
    }
}
