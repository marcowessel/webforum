@props(['sort', 'routeName', 'routeParams' => []])

@php
    $sortLabels = \App\Models\Topic::sortLabels();
    $sortDescriptions = \App\Models\Topic::sortDescriptions();
    $currentSortLabel = $sortLabels[$sort] ?? $sortLabels['recommended'];
@endphp

<!-- SORTIERUNG-DROPDOWN -->
<div class="flex flex-wrap items-center gap-2.5 shrink-0">
    <span class="font-bold text-ink flex items-center gap-2 text-sm">
        <x-icons.arrows-up-down class="w-5 h-5 text-amberwarm" />
        <span>Sortierung:</span>
    </span>
    <div class="sort-dropdown relative">
        <x-hint-bubble text="Wähle hier aus, in welcher Reihenfolge die Plauschrunden auf dem Tisch liegen.">
            <button type="button" onclick="window.PlauderStuebchen.toggleSortDropdown(this)" aria-haspopup="listbox" aria-expanded="false"
                class="sort-dropdown-btn btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold text-sm inline-flex items-center justify-between gap-3 whitespace-nowrap cursor-pointer">
                <span>{{ $currentSortLabel }}</span>
                <x-icons.chevron-down class="sort-chevron w-5 h-5 text-amberwarm transition-transform duration-200" />
            </button>
        </x-hint-bubble>
        <ul role="listbox"
            class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-full w-max rounded-xl border-2 border-borderwarm bg-[#F4E9D8] shadow-xl p-1.5 flex flex-col gap-1 z-30">
            @foreach ($sortLabels as $sortKey => $sortLabel)
                <li>
                    <x-hint-bubble position="left" class="w-full" :text="$sortDescriptions[$sortKey] ?? ''">
                        <a href="{{ route($routeName, array_merge($routeParams, ['sort' => $sortKey])) }}"
                            role="option" aria-selected="{{ $sort === $sortKey ? 'true' : 'false' }}"
                            class="w-full text-left px-4 py-2 rounded-lg font-bold text-sm {{ $sort === $sortKey ? 'bg-amberwarm text-parchment hover:bg-[#9A4406]' : 'text-ink hover:bg-canvas' }} transition-colors flex items-center gap-2 whitespace-nowrap no-underline">
                            <span>{{ $sortLabel }}</span>
                        </a>
                    </x-hint-bubble>
                </li>
            @endforeach
        </ul>
    </div>
</div>
