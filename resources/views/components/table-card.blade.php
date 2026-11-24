@props(['category'])

@php
    $theme = \App\Support\TableTheme::forColor($category->color);
@endphp

<article role="listitem" class="plaudertisch-card flex flex-col">
    <div class="plaudertisch-surface flex-1 flex flex-col justify-between">
        <!-- DURCHGEHENDE TISCHDECKE VON LINKS NACH RECHTS -->
        <div class="tischdecke-header {{ $theme['cloth'] }} px-5 sm:px-6 pt-5 pb-4 flex flex-col gap-3.5">
            <div class="flex items-center gap-3.5">
                <div class="w-16 h-16 rounded-2xl border-2 {{ $theme['iconBox'] }} flex items-center justify-center shrink-0 shadow-sm">
                    <x-table-icon :icon="$category->icon" />
                </div>
                <h2 class="text-[1.75rem] sm:text-[1.85rem] font-bold text-parchment leading-tight">
                    <a href="{{ route('tables.show', $category) }}" class="hover:underline decoration-2 underline-offset-4 text-parchment">
                        {{ $category->name }}
                    </a>
                </h2>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                <x-table-tag :category="$category" />
                <span class="inline-flex items-center gap-1.5 text-sm font-bold {{ $theme['stats'] }} text-parchment px-3.5 py-1 rounded-lg border border-parchment/35 shadow-2xs whitespace-nowrap">
                    <span><strong class="text-amberlight font-extrabold">{{ $category->topics_count ?? 0 }}</strong> {{ ($category->topics_count ?? 0) === 1 ? 'Plausch' : 'Pläusche' }}</span>
                    <span aria-hidden="true">·</span>
                    <span><strong class="text-amberlight font-extrabold">{{ $category->posts_count ?? 0 }}</strong> {{ ($category->posts_count ?? 0) === 1 ? 'Wortmeldung' : 'Wortmeldungen' }}</span>
                </span>
            </div>
        </div>

        <!-- UNTERER TISCHKARTEN-KORPUS -->
        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-2.5">
            <p class="text-ink text-base leading-relaxed backdrop-blur-[3px] rounded-xl">
                {{ $category->description }}
            </p>

            <div class="flex flex-col gap-3">
                <div class="table-card-divider my-0.5" aria-hidden="true"></div>
                @if ($category->latestTopic)
                    <p class="text-sm text-inkmuted">
                        Zuletzt aktiv: <strong class="text-ink">{{ $category->latestTopic->last_activity_at?->diffForHumans() }}</strong>
                    </p>
                @else
                    <p class="text-sm text-inkmuted">
                        Noch keine Plauschrunde – nimm gerne als Erste oder Erster Platz!
                    </p>
                @endif

                <a href="{{ route('tables.show', $category) }}"
                    class="group btn-3d btn-3d-amber px-5 py-3 rounded-xl font-bold text-base w-full flex items-center justify-between gap-3 no-underline">
                    <span class="inline-flex items-center gap-2.5">
                        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 26" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M1.5 8H6.5M0.8 13.5H7.5M2.2 19H6.5" stroke-width="2.3" stroke-linecap="round" opacity="0.9" />
                            <path d="M7.5 5.5L10.5 8L7.5 10.5" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13 4V15.5H23.5" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13 15.5L11.5 23.5M22.5 15.5L24 23.5" stroke-width="2.8" stroke-linecap="round" />
                            <path d="M26.5 10.5H30.5M28.5 10.5V23.5" stroke-width="2.6" stroke-linecap="round" />
                        </svg>
                        <span>An diesen Tisch setzen</span>
                    </span>
                    <svg class="w-7 h-7 shrink-0 transition-transform duration-200 group-hover:translate-x-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</article>
