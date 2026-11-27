@php
    $statusCode = trim($__env->yieldContent('code', 'Fehler'));
    $pageTitle = trim($__env->yieldContent('title', 'Kleiner Hinweis'));
    $accent = trim($__env->yieldContent('accent', 'amber'));
    $minimal = trim($__env->yieldContent('minimal', '0')) === '1';

    $referer = request()->headers->get('referer');
    $sessionPrevious = (! $minimal && request()->hasSession()) ? request()->session()->previousUrl() : null;
    $previousUrl = (is_string($referer) && $referer !== '') ? $referer : $sessionPrevious;
    $currentUrl = request()->fullUrl();
    $appHost = parse_url(route('home'), PHP_URL_HOST);
    $previousHost = is_string($previousUrl) ? parse_url($previousUrl, PHP_URL_HOST) : null;
    $hasInternalPrevious = ! $minimal
        && is_string($previousUrl)
        && $previousUrl !== ''
        && $previousHost === $appHost
        && rtrim($previousUrl, '/') !== rtrim($currentUrl, '/');

    $accentClasses = match ($accent) {
        'terracotta' => [
            'border' => 'border-t-terracotta',
            'badge' => 'bg-terracotta/15 text-terracotta border-terracotta/40',
            'eyebrow' => 'text-terracotta',
        ],
        'sage' => [
            'border' => 'border-t-sage',
            'badge' => 'bg-sage/15 text-sagedark border-sage/40',
            'eyebrow' => 'text-sagedark',
        ],
        default => [
            'border' => 'border-t-amberwarm',
            'badge' => 'bg-amberlight/60 text-amberdark border-amberwarm/40',
            'eyebrow' => 'text-amberdark',
        ],
    };
@endphp

<x-layouts.app :title="$pageTitle.' – Das PlauderStübchen'" :minimal="$minimal">
    <section aria-labelledby="error-heading" class="flex-1 flex flex-col justify-center py-4 sm:py-8">
        <div class="card-elevated rounded-3xl p-7 sm:p-10 border-t-8 {{ $accentClasses['border'] }} max-w-3xl w-full mx-auto flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="w-16 h-16 rounded-2xl border-2 {{ $accentClasses['badge'] }} flex items-center justify-center shrink-0 shadow-xs" aria-hidden="true">
                    @yield('icon')
                </div>
                <div>
                    <span class="text-sm font-bold uppercase tracking-wider {{ $accentClasses['eyebrow'] }} block">
                        @yield('eyebrow', 'Kleiner Hinweis aus dem Stübchen')
                    </span>
                    <h1 id="error-heading" class="text-3xl sm:text-4xl font-bold text-ink mt-1 leading-tight">
                        @yield('heading')
                    </h1>
                </div>
            </div>

            <p class="text-ink leading-relaxed">
                @yield('message')
            </p>

            @hasSection('extra')
                <div class="pt-1">
                    @yield('extra')
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-3.5 pt-2">
                @hasSection('primary_action')
                    @yield('primary_action')
                @elseif ($hasInternalPrevious)
                    <a href="{{ $previousUrl }}"
                        class="group btn-3d btn-3d-sage px-6 py-3.5 min-h-[56px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                        <x-icons.arrow-left class="w-6 h-6 transition-transform group-hover:-translate-x-1" />
                        <span>Wieder zurück</span>
                    </a>
                @else
                    <a href="{{ route('home') }}"
                        class="btn-3d btn-3d-sage px-6 py-3.5 min-h-[56px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                        <x-icons.home class="w-6 h-6" />
                        <span>Zur Übersicht aller Plaudertische</span>
                    </a>
                @endif
            </div>

            <div class="pt-4 border-t-2 border-borderwarm/70 flex flex-wrap items-center justify-between gap-2 text-sm text-inkmuted">
                <span>Über das Logo oben links kommst du jederzeit zur Startseite.</span>
                <span class="font-bold">Fehler-Code: {{ $statusCode }}</span>
            </div>

            @if (config('app.debug') && isset($exception))
                <details class="rounded-2xl border-2 border-borderwarm bg-recessed p-4 text-sm text-ink">
                    <summary class="font-bold cursor-pointer select-none">
                        Technische Angaben (nur im Entwicklermodus sichtbar)
                    </summary>
                    <dl class="mt-3 grid grid-cols-1 gap-2 font-mono text-xs break-words">
                        <div>
                            <dt class="font-bold text-inkmuted">Ausnahme</dt>
                            <dd>{{ $exception::class }}</dd>
                        </div>
                        @if ($exception->getMessage() !== '')
                            <div>
                                <dt class="font-bold text-inkmuted">Meldung</dt>
                                <dd>{{ $exception->getMessage() }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="font-bold text-inkmuted">Ort</dt>
                            <dd>{{ $exception->getFile() }}:{{ $exception->getLine() }}</dd>
                        </div>
                        <div>
                            <dt class="font-bold text-inkmuted">Aufgerufene Adresse</dt>
                            <dd>{{ request()->fullUrl() }}</dd>
                        </div>
                    </dl>
                </details>
            @endif
        </div>
    </section>
</x-layouts.app>
