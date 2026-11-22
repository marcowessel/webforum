<x-layouts.app title="Im Stübchen suchen – Das PlauderStübchen">
    <section class="flex flex-col gap-8" aria-labelledby="heading-search">
        <div>
            <a href="{{ route('home') }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <svg class="w-6 h-6 text-amberwarm shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Zurück zur Übersicht aller 12 Plaudertische</span>
            </a>
        </div>

        <div class="card-elevated rounded-3xl p-6 sm:p-8 border-t-8 border-t-amberwarm flex flex-col gap-5">
            <h1 id="heading-search" class="text-2xl sm:text-3xl font-bold text-ink">
                🔍 Im PlauderStübchen stöbern &amp; suchen
            </h1>

            <x-search-form input-id="search-page-input" :query="$query" />
        </div>

        @if ($query !== '')
            <x-topic-list-panel
                :title="$topics->total() . ' Treffer für „' . $query . '“'"
                subtitle="Gefundene Plauschrunden an allen 12 Plaudertischen"
                subtitle-color="text-amberdark"
                icon-box-class="bg-amberlight text-amberdark border-amberwarm"
                :topics="$topics"
                :sort="$sort"
                route-name="search"
                :route-params="['q' => $query]"
                :show-table="true"
                :empty-message="'Für „' . $query . '“ haben wir an den 12 Tischen leider noch keinen passenden Plausch gefunden.'"
                empty-hint="Versuche es gerne mit einem kürzeren Stichwort (z. B. „Kuchen“, „Garten“ oder „Tee“).">
                <x-slot:icon>
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </x-slot:icon>
            </x-topic-list-panel>

            <x-pagination :paginator="$topics" />
        @endif
    </section>
</x-layouts.app>
