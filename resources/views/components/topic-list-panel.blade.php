@props([
    'title',
    'subtitle',
    'subtitleColor' => 'text-sagedark',
    'iconBoxClass' => 'bg-sagelight text-sagedark border-sage',
    'topics',
    'sort',
    'routeName',
    'routeParams' => [],
    'showTable' => false,
    'emptyMessage' => 'In diesem Bereich liegt noch keine Plauschrunde auf dem Tisch.',
    'emptyHint' => null,
])

<div class="table-section-panel rounded-3xl border-2 border-borderdark shadow-md">
    <div class="bg-parchment rounded-t-[calc(1.5rem-2px)] border-b-2 border-borderwarm px-5 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl {{ $iconBoxClass }} border-2 flex items-center justify-center shrink-0" aria-hidden="true">
                {{ $icon }}
            </div>
            <div class="flex flex-col">
                <h2 class="text-2xl sm:text-3xl font-bold text-ink leading-tight">
                    {{ $title }}
                </h2>
                <p class="text-sm sm:text-base font-bold {{ $subtitleColor }}">
                    {{ $subtitle }}
                </p>
            </div>
        </div>

        <x-sort-dropdown :sort="$sort" :route-name="$routeName" :route-params="$routeParams" />
    </div>

    <div class="plausch-list bg-[#BDA280] rounded-b-[calc(1.5rem-2px)] p-5 sm:p-6 flex flex-col gap-5">
        @forelse ($topics as $topic)
            <x-topic-card :topic="$topic" :show-table="$showTable" />
        @empty
            <div class="card-elevated rounded-3xl p-8 text-center flex flex-col items-center gap-3">
                <p class="{{ $emptyHint ? 'text-ink font-bold text-lg' : 'text-inkmuted font-bold' }}">
                    {{ $emptyMessage }}
                </p>
                @if ($emptyHint)
                    <p class="text-inkmuted">
                        {{ $emptyHint }}
                    </p>
                @endif
            </div>
        @endforelse
    </div>
</div>
