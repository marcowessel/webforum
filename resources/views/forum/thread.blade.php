<x-layouts.app title="{{ $topic->title }} – Das PlauderStübchen">
    @php
        $theme = \App\Support\TableTheme::forColor($topic->category->color);
    @endphp

    <section id="view-thread" class="flex flex-col gap-8" aria-labelledby="heading-thread">
        <!-- Obere Standort- & Zurück-Leiste -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('tables.show', $topic->category) }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <x-icons.arrow-left class="w-6 h-6 text-amberwarm transition-transform group-hover:-translate-x-1" />
                <span>Zurück zum Plaudertisch</span>
            </a>

            <a href="{{ route('home') }}"
                class="btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <span>Alle 12 Plaudertische anzeigen</span>
            </a>
        </div>

        @include('forum.partials.opening-post')

        <!-- Liste der weiteren Wortmeldungen (leicht eingerückt mit Wertschätzungs-Spalte links) -->
        <div id="posts-container" class="pl-3 sm:pl-6 border-l-4 border-borderwarm/50 flex flex-col gap-6">
            @forelse ($posts as $index => $post)
                <x-post-card
                    :post="$post"
                    :topic="$topic"
                    :reply-number="($posts->firstItem() ?? 1) + $index"
                    :user-vote="$userVotes[$post->id] ?? null"
                />
            @empty
                <div class="card-elevated rounded-3xl p-6 text-center text-inkmuted font-bold">
                    Noch gibt es hier keine weiteren Wortmeldungen. Schreibe gerne als Erste oder Erster deine Gedanken dazu!
                </div>
            @endforelse

            <x-pagination :paginator="$posts" />
        </div>

        @include('forum.partials.reply-form')
    </section>

    @auth
        <x-modals.edit-topic :topic="$topic" />
        <x-modals.edit-post />
        <x-modals.delete-confirm />
        <x-modals.archive-confirm :topic="$topic" />
    @endauth
</x-layouts.app>
