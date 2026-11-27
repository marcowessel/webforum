@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Seiten-Navigation" class="bg-parchment border-2 border-borderdark rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        @if ($paginator->onFirstPage())
            <span class="px-5 py-3 rounded-xl border-2 border-borderwarm bg-recessed text-inkmuted font-bold opacity-60 cursor-not-allowed inline-flex items-center gap-2.5">
                <x-icons.arrow-left class="w-7 h-7" />
                <span>Vorherige Seite</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="group btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold no-underline inline-flex items-center gap-2.5">
                <x-icons.arrow-left class="w-7 h-7 text-amberwarm transition-transform group-hover:-translate-x-1" />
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
                <x-icons.arrow-right class="w-7 h-7 transition-transform group-hover:translate-x-1" />
            </a>
        @else
            <span class="px-5 py-3 rounded-xl border-2 border-borderwarm bg-recessed text-inkmuted font-bold opacity-60 cursor-not-allowed inline-flex items-center gap-2.5">
                <span>Nächste Seite</span>
                <x-icons.arrow-right class="w-7 h-7" />
            </span>
        @endif
    </nav>
@endif
