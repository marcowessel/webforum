<?php

namespace App\Providers;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\ViewErrorBag;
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

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perHour(5)
                ->by($request->ip() ?? 'unknown')
                ->response(function (Request $request) {
                    return back()
                        ->withErrors(['name' => '🛡️ Kleine Sicherheitspause: Von diesem Anschluss wurden gerade mehrere Plätze eingerichtet. Bitte warte eine kleine Weile, bevor du es erneut probierst.'])
                        ->withInput($request->only('name'));
                });
        });

        RateLimiter::for('create-topic', function (Request $request): Limit {
            return Limit::perMinutes(10, 5)
                ->by((string) ($request->user()?->id ?? $request->ip() ?? 'unknown'))
                ->response(function () {
                    return back()
                        ->withErrors(['title' => '🛡️ Kurze Verschnaufpause: Du hast gerade mehrere neue Plauschrunden kurz hintereinander eröffnet. Bitte warte ein paar Minuten, bevor du die nächste Runde startest.'])
                        ->withInput();
                });
        });

        RateLimiter::for('create-post', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by((string) ($request->user()?->id ?? $request->ip() ?? 'unknown'))
                ->response(function () {
                    return back()
                        ->withErrors(['body' => '🛡️ Kurze Verschnaufpause: Du hast gerade sehr viele Wortmeldungen direkt hintereinander abgeschickt. Warte bitte eine Minute, bevor du weiterschreibst.'])
                        ->withInput();
                });
        });

        // Share ordered table links for the global header navigation without repeating
        // the query in every controller; guard preserves explicit view overrides and
        // stays fault-tolerant on minimal error pages or database outages.
        View::composer('components.layouts.app', function (BladeView $view): void {
            if (! View::shared('errors')) {
                View::share('errors', new ViewErrorBag);
            }

            if ($view->getData()['minimal'] ?? false) {
                $view->with('navCategories', collect());

                return;
            }

            if (! $view->offsetExists('navCategories')) {
                try {
                    $view->with('navCategories', Category::query()->orderBy('sort_order')->get(['id', 'name', 'slug', 'sort_order']));
                } catch (\Throwable) {
                    $view->with('navCategories', collect());
                }
            }
        });
    }
}
