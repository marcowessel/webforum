<?php

namespace App\Providers;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Ensure relative timestamps (e.g., diffForHumans) always render in German.
        Carbon::setLocale('de');

        // Share ordered table links for the global header navigation without repeating
        // the query in every controller; guard preserves explicit view overrides.
        View::composer('components.layouts.app', function (BladeView $view): void {
            if (! $view->offsetExists('navCategories')) {
                $view->with('navCategories', Category::query()->orderBy('sort_order')->get(['id', 'name', 'slug', 'sort_order']));
            }
        });
    }
}
