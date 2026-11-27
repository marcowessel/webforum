<x-layouts.app title="{{ $category->name }} – Das PlauderStübchen" :active-category="$category">
    @php
        $theme = \App\Support\TableTheme::forColor($category->color);
    @endphp

    <section id="view-table" class="flex flex-col gap-8" aria-labelledby="heading-table">
        <!-- Zurück-Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <x-icons.arrow-left class="w-6 h-6 text-amberwarm transition-transform group-hover:-translate-x-1" />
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
                                <x-icons.plus class="w-5 h-5 text-amberwarm" />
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
                            <x-icons.bars-left class="w-6 h-6 text-amberwarm" />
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
                    <x-icons.heart class="w-7 h-7" />
                @elseif ($section === 'album')
                    <x-icons.book-open class="w-7 h-7" />
                @else
                    <x-icons.chat-bubble class="w-7 h-7" />
                @endif
            </x-slot:icon>
        </x-topic-list-panel>

        <x-pagination :paginator="$sectionTopics" />
    </section>
</x-layouts.app>
