@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Seiten-Navigation" class="bg-parchment border-2 border-borderdark rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        @if ($paginator->onFirstPage())
            <span class="px-5 py-3 rounded-xl border-2 border-borderwarm bg-recessed text-inkmuted font-bold opacity-60 cursor-not-allowed inline-flex items-center gap-2.5">
                <svg class="w-7 h-7 shrink-0" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Vorherige Seite</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="group btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold no-underline inline-flex items-center gap-2.5">
                <svg class="w-7 h-7 text-amberwarm shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Vorherige Seite</span>
            </a>
        @endif

        <span class="inline-flex flex-wrap items-baseline justify-center gap-x-2 font-bold text-ink px-3">
            <span>Seite</span>
            <strong class="text-xl sm:text-2xl font-extrabold text-amberwarm tabular-nums">{{ $paginator->currentPage() }}</strong>
            <span>von</span>
            <strong class="text-xl sm:text-2xl font-extrabold text-amberwarm tabular-nums">{{ $paginator->lastPage() }}</strong>
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="group btn-3d btn-3d-amber px-5 py-3 rounded-xl font-bold no-underline inline-flex items-center gap-2.5">
                <span>Nächste Seite</span>
                <svg class="w-7 h-7 shrink-0 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        @else
            <span class="px-5 py-3 rounded-xl border-2 border-borderwarm bg-recessed text-inkmuted font-bold opacity-60 cursor-not-allowed inline-flex items-center gap-2.5">
                <span>Nächste Seite</span>
                <svg class="w-7 h-7 shrink-0" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </span>
        @endif
    </nav>
@endif
