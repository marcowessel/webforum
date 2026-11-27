<x-layouts.app title="{{ $category->name }} – Das PlauderStübchen" :active-category="$category">
    @php
        $theme = \App\Support\TableTheme::forColor($category->color);
    @endphp

    <section id="view-table" class="flex flex-col gap-8" aria-labelledby="heading-table">
        <!-- Zurück-Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <svg class="w-6 h-6 text-amberwarm shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Zurück zur Übersicht aller 12 Plaudertische</span>
            </a>
        </div>

        <!-- MARKANTER TISCH-HEADER OBEN -->
        <div class="plaudertisch-card">
            <div class="plaudertisch-surface flex flex-col">
                <div class="tischdecke-header {{ $theme['cloth'] }} px-6 sm:px-8 py-6 flex flex-col gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex items-start gap-4 sm:gap-5">
                            <div id="active-table-icon"
                                class="w-[72px] h-[72px] sm:w-20 sm:h-20 p-2.5 rounded-2xl {{ $theme['iconBox'] }} border-2 flex items-center justify-center shrink-0 shadow-md">
                                <x-table-icon :icon="$category->icon" size="w-full h-full" />
                            </div>
                            <h1 id="heading-table" class="text-3xl sm:text-4xl font-bold text-parchment drop-shadow-xs">
                                {{ $category->name }}
                            </h1>
                        </div>

                        <x-hint-bubble position="bottom" class="self-start shrink-0" text="Legt ein neues Gesprächsthema direkt auf diesen Plaudertisch.">
                            <button type="button"
                                onclick="window.PlauderStuebchen.openModal('{{ auth()->check() ? 'new-topic-modal' : 'auth-modal' }}')"
                                class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold flex items-center gap-2.5 text-ink">
                                <svg class="w-5 h-5 text-amberwarm" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Neuen Plausch an diesem Tisch beginnen</span>
                            </button>
                        </x-hint-bubble>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <x-table-tag :category="$category" />
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold {{ $theme['stats'] }} text-parchment px-3.5 py-1 rounded-lg border border-parchment/35 shadow-2xs whitespace-nowrap">
                            <span><strong class="text-amberlight font-extrabold">{{ $category->topics_count ?? 0 }}</strong> {{ ($category->topics_count ?? 0) === 1 ? 'Plausch' : 'Pläusche' }}</span>
                            <span aria-hidden="true">·</span>
                            <span><strong class="text-amberlight font-extrabold">{{ $category->posts_count ?? 0 }}</strong> {{ ($category->posts_count ?? 0) === 1 ? 'Wortmeldung' : 'Wortmeldungen' }}</span>
                        </span>
                    </div>
                </div>

                <!-- Unterer Teil der Tisch-Karte -->
                <div class="p-6 sm:p-8 flex flex-col gap-5">
                    <p class="text-ink text-lg leading-[1.55] backdrop-blur-[3px] rounded-xl">
                        {{ $category->description }}
                    </p>

                    <div class="box-recessed rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        role="group" aria-label="Bereich auf diesem Plaudertisch auswählen">
                        <span class="font-bold text-ink flex items-center gap-2.5 shrink-0">
                            <svg class="w-6 h-6 text-amberwarm shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                            <span>Ansicht auf dem Tisch:</span>
                        </span>
                        <div class="flex flex-wrap gap-1.5 sm:gap-1">
                            <x-hint-bubble text="Zeigt alle laufenden Plauschrunden an diesem Tisch, in denen du mitlesen und antworten kannst.">
                                <a href="{{ route('tables.show', ['category' => $category, 'bereich' => 'aktuell', 'sort' => $sort]) }}"
                                    aria-pressed="{{ $section === 'aktuell' ? 'true' : 'false' }}"
                                    class="btn-3d {{ $section === 'aktuell' ? 'btn-3d-amber' : 'btn-3d-light' }} px-4 py-2 rounded-xl sm:rounded-l-xl sm:rounded-r-none font-bold text-sm no-underline">
                                    💬 Aktuelle Pläusche ({{ $activeTopics->total() }})
                                </a>
                            </x-hint-bubble>
                            <x-hint-bubble text="Besondere Herzstücke dieses Tisches, die von der Guten Seele fest oben aufgelegt wurden.">
                                <a href="{{ route('tables.show', ['category' => $category, 'bereich' => 'herzen', 'sort' => $sort]) }}"
                                    aria-pressed="{{ $section === 'herzen' ? 'true' : 'false' }}"
                                    class="btn-3d {{ $section === 'herzen' ? 'btn-3d-amber' : 'btn-3d-light' }} px-4 py-2 rounded-xl sm:rounded-none font-bold text-sm no-underline">
                                    💛 Herzenspläusche ({{ $pinnedTopics->total() }})
                                </a>
                            </x-hint-bubble>
                            <x-hint-bubble text="Abgeschlossene Plauschrunden zum gemütlichen Nachlesen und Schmökern (ohne neue Antworten).">
                                <a href="{{ route('tables.show', ['category' => $category, 'bereich' => 'album', 'sort' => $sort]) }}"
                                    aria-pressed="{{ $section === 'album' ? 'true' : 'false' }}"
                                    class="btn-3d {{ $section === 'album' ? 'btn-3d-amber' : 'btn-3d-light' }} px-4 py-2 rounded-xl sm:rounded-r-xl sm:rounded-l-none font-bold text-sm no-underline">
                                    📚 Erinnerungsalbum ({{ $archivedTopics->total() }})
                                </a>
                            </x-hint-bubble>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $sectionTopics = match ($section) {
                'herzen' => $pinnedTopics,
                'album' => $archivedTopics,
                default => $activeTopics,
            };
            $sectionTitle = match ($section) {
                'herzen' => 'Herzenspläusche',
                'album' => 'Erinnerungsalbum',
                default => 'Aktuelle Pläusche',
            };
            $sectionSubtitle = match ($section) {
                'herzen' => 'Die besten Herzstücke des Tisches',
                'album' => 'Abgeschlossene Pläusche zum Schmökern',
                default => 'Offene Gesprächsrunden zum Mitlesen & Antworten',
            };
            $sectionSubtitleColor = match ($section) {
                'herzen' => 'text-amberdark',
                'album' => 'text-inkmuted',
                default => 'text-sagedark',
            };
            $sectionIconBox = match ($section) {
                'herzen' => 'bg-amberlight text-amberdark border-amberwarm',
                'album' => 'bg-sand text-ink border-stone-700',
                default => 'bg-sagelight text-sagedark border-sage',
            };
        @endphp

        <!-- AKTIVER BEREICH -->
        <x-topic-list-panel
            :title="$sectionTitle"
            :subtitle="$sectionSubtitle"
            :subtitle-color="$sectionSubtitleColor"
            :icon-box-class="$sectionIconBox"
            :topics="$sectionTopics"
            :sort="$sort"
            route-name="tables.show"
            :route-params="['category' => $category, 'bereich' => $section]">
            <x-slot:icon>
                @if ($section === 'herzen')
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                    </svg>
                @elseif ($section === 'album')
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                @else
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                    </svg>
                @endif
            </x-slot:icon>
        </x-topic-list-panel>

        <x-pagination :paginator="$sectionTopics" />
    </section>
</x-layouts.app>
