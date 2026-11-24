@props([
    'inputId' => 'search-input',
    'label' => 'Plausch suchen:',
    'query' => '',
    'showIcon' => true,
])

<!-- Suchbox (Schicht 2 -> Schicht 3) -->
<form method="GET" action="{{ route('search') }}"
    class="box-recessed rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
    <label for="{{ $inputId }}" class="font-bold text-ink flex items-center gap-2 shrink-0">
        @if ($showIcon)
            <svg class="w-6 h-6 text-amberwarm shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
        @endif
        <span>{{ $label }}</span>
    </label>
    <div class="flex-1 flex flex-col sm:flex-row items-stretch gap-2 sm:gap-0">
        <input type="search" id="{{ $inputId }}" name="q" value="{{ $query }}"
            enterkeyhint="search"
            placeholder="Hier Suchwort eintippen (z. B. Apfelkuchen, Rosen, Rätsel)..."
            class="input-on-dark flex-1 px-4 py-3 rounded-xl sm:rounded-l-xl sm:rounded-r-none sm:border-r-0 sm:mt-[5px] font-bold text-ink" />
        <button type="submit"
            class="btn-3d btn-3d-amber px-5 py-3 rounded-xl sm:rounded-r-xl sm:rounded-l-none sm:mb-[5px] font-bold shrink-0">
            Im Stübchen suchen
        </button>
    </div>
</form>
