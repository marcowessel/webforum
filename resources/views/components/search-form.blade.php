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
            <x-icons.search class="w-6 h-6 text-amberwarm" />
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
