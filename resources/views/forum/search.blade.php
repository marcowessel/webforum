<x-layouts.app title="Im Stübchen suchen – Das PlauderStübchen">
    <section class="flex flex-col gap-8" aria-labelledby="heading-search">
        <div>
            <a href="{{ route('home') }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <x-icons.arrow-left class="w-6 h-6 text-amberwarm transition-transform group-hover:-translate-x-1" />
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
                    <x-icons.search class="w-7 h-7" />
                </x-slot:icon>
            </x-topic-list-panel>

            <x-pagination :paginator="$topics" />
        @endif
    </section>
</x-layouts.app>
