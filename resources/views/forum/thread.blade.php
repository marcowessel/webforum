<x-layouts.app title="{{ $topic->title }} – Das PlauderStübchen">
    @php
        $theme = \App\Support\TableTheme::forColor($topic->category->color);
    @endphp

    <section id="view-thread" class="flex flex-col gap-8" aria-labelledby="heading-thread">
        <!-- Obere Standort- & Zurück-Leiste -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('tables.show', $topic->category) }}"
                class="group btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <svg class="w-6 h-6 text-amberwarm shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Zurück zum Plaudertisch</span>
            </a>

            <a href="{{ route('home') }}"
                class="btn-3d btn-3d-light px-5 py-3 min-h-[54px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 no-underline">
                <span>Alle 12 Plaudertische anzeigen</span>
            </a>
        </div>

        <!-- Gemeinsame Karte: Farbige Meta-Leiste (glatt ohne Deckenmuster/Naht) + Titel & Eröffnungsbeitrag -->
        <article class="{{ $topic->is_pinned ? 'card-herzensplausch' : ($topic->is_locked ? 'card-erinnerungsalbum' : 'card-elevated') }} rounded-3xl overflow-hidden flex flex-col">
            <div class="{{ $theme['cloth'] }} px-6 sm:px-8 py-3.5 border-b-2 border-ink/20 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    @if ($topic->is_pinned)
                        <x-hint-bubble position="bottom" text="Dieser Plausch liegt uns besonders am Herzen und hat deshalb einen festen Platz ganz oben auf dem Tisch.">
                            <span tabindex="0" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-lg bg-amberlight text-amberdark font-bold text-sm border border-ink/25 shadow-xs cursor-help">
                                💛 Herzensplausch
                            </span>
                        </x-hint-bubble>
                    @endif
                    @if ($topic->is_locked)
                        <x-hint-bubble position="bottom" text="Dieser Plausch ist abgeschlossen und liegt im Erinnerungsalbum. Du kannst alle Wortmeldungen weiterhin in Ruhe lesen, aber keine neuen Antworten mehr anfügen.">
                            <span tabindex="0" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-lg bg-recessed text-ink font-bold text-sm border border-ink/25 shadow-xs cursor-help">
                                📚 Im Erinnerungsalbum
                            </span>
                        </x-hint-bubble>
                    @endif
                    <x-table-tag :category="$topic->category" />
                </div>

                <span id="reply-counter"
                    class="inline-flex items-center gap-1.5 text-sm font-bold {{ $theme['stats'] }} text-parchment px-3.5 py-1 rounded-lg border border-parchment/35 shadow-2xs whitespace-nowrap">
                    <strong class="text-amberlight font-extrabold">{{ $posts->total() }}</strong> {{ $posts->total() === 1 ? 'Wortmeldung' : 'Wortmeldungen' }}
                </span>
            </div>

            <div class="p-6 sm:p-8 flex flex-col gap-5">
                <h1 id="heading-thread" class="text-3xl sm:text-4xl font-bold text-ink">
                    {{ $topic->title }}
                </h1>

                <div class="box-recessed rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl {{ $topic->user?->isStaff() ? 'bg-sage border-sagedark' : 'bg-amberwarm border-amberdark' }} text-parchment font-editorial font-bold text-xl flex items-center justify-center border-2 shrink-0 shadow-xs">
                            {{ $topic->authorInitials() }}
                        </div>
                        <div>
                            <span class="font-bold text-ink block text-lg">{{ $topic->authorDisplayName() }}</span>
                            <span class="text-sm text-inkmuted">
                                {{ $topic->user === null ? 'Konto auf eigenen Wunsch aufgelöst' : 'Mitglied im Stübchen · Eröffnungsbeitrag' }}
                            </span>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-ink bg-parchment px-3.5 py-1.5 rounded-xl border-2 border-borderwarm">
                        Eröffnungsbeitrag · {{ $topic->created_at->format('d.m.Y, H:i') }} Uhr
                    </span>
                </div>

                <div class="text-ink space-y-4 px-1 whitespace-pre-line">{{ $topic->body }}</div>

                @php
                    $hasTopicManageActions = auth()->check() && (auth()->user()->can('update', $topic) || auth()->user()->can('delete', $topic));
                @endphp

                <div id="opening-post-actions"
                    class="pt-2 {{ $hasTopicManageActions ? 'flex flex-col items-stretch gap-5' : 'opening-actions-responsive' }}">
                    <x-vote-capsule :model="$topic" :route="route('topics.vote', $topic)" :user-vote="$topicUserVote" orientation="horizontal" />

                    <div class="{{ $hasTopicManageActions ? 'pt-4 border-t-2 border-recessed flex flex-wrap items-center gap-x-3 gap-y-4' : 'opening-actions-buttons' }}">
                        @can('update', $topic)
                            <x-hint-bubble text="Hier kannst du die Überschrift oder die einleitenden Worte deiner Plauschrunde korrigieren.">
                                <button type="button"
                                    onclick="window.PlauderStuebchen.openEditTopicModal('{{ route('topics.update', $topic) }}', {{ \Illuminate\Support\Js::from($topic->title) }}, {{ \Illuminate\Support\Js::from($topic->body) }})"
                                    class="btn-3d btn-3d-light px-4 py-2.5 rounded-xl font-bold text-sm">
                                    ✏️ Plauschrunde ausbessern
                                </button>
                            </x-hint-bubble>
                        @endcan

                        @can('delete', $topic)
                            <x-hint-bubble text="Nimmt diese Plauschrunde nach einer Sicherheitsabfrage dauerhaft vom Tisch.">
                                <button type="button"
                                    onclick="window.PlauderStuebchen.openDeleteModal('{{ route('topics.destroy', $topic) }}', 'diese gesamte Plauschrunde')"
                                    class="btn-3d btn-3d-terracotta px-4 py-2.5 rounded-xl font-bold text-sm">
                                    🗑️ Plauschrunde entfernen
                                </button>
                            </x-hint-bubble>
                        @endcan

                        <x-hint-bubble class="{{ $hasTopicManageActions ? 'sm:ml-auto' : '' }}" text="Bringt dich sanft nach unten zum Schreibfeld, um deine eigenen Gedanken in diese Runde zu legen.">
                            <a href="#schreibbereich" data-smooth-scroll
                                class="btn-3d btn-3d-amber px-5 py-2.5 rounded-xl font-bold inline-flex items-center gap-2 text-sm no-underline">
                                <span>✍️ Eigene Wortmeldung dazuschreiben</span>
                            </a>
                        </x-hint-bubble>
                    </div>
                </div>
            </div>
        </article>

        <!-- Liste der weiteren Wortmeldungen (leicht eingerückt mit Wertschätzungs-Spalte links) -->
        <div id="posts-container" class="pl-3 sm:pl-6 border-l-4 border-borderwarm/50 flex flex-col gap-6">
            @forelse ($posts as $index => $post)
                @php
                    $isAuthorDeleted = $post->user === null;
                    $isStaffPost = $post->user?->isStaff() ?? false;
                    $isOwnPost = auth()->check() && $post->user_id === auth()->id();
                    $replyNumber = ($posts->firstItem() ?? 1) + $index;
                    $cardBorder = match (true) {
                        $isOwnPost => 'border-l-8 border-l-amberwarm',
                        $isStaffPost => 'border-l-8 border-l-sage',
                        default => '',
                    };
                @endphp

                <div id="post-{{ $post->id }}" class="flex flex-col sm:flex-row items-stretch sm:items-start gap-3 sm:gap-4">
                    <x-vote-capsule :model="$post" :route="route('posts.vote', $post)" :user-vote="$userVotes[$post->id] ?? null" orientation="vertical" />

                    <article class="flex-1 min-w-0 card-elevated rounded-3xl p-6 sm:p-8 {{ $cardBorder }} flex flex-col gap-4">
                        <div class="box-recessed rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3.5">
                                @if ($isAuthorDeleted)
                                    <div class="w-12 h-12 rounded-2xl bg-parchment text-ink font-bold text-xl flex items-center justify-center border-2 border-borderdark shrink-0">
                                        🕊️
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-2xl {{ $isStaffPost ? 'bg-sage border-sagedark' : 'bg-amberwarm border-amberdark' }} text-parchment font-editorial font-bold text-xl flex items-center justify-center border-2 shrink-0">
                                        {{ $post->authorInitials() }}
                                    </div>
                                @endif

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-ink text-lg">
                                            {{ $post->authorDisplayName() }}{{ $isOwnPost ? ' (Du)' : '' }}
                                        </span>

                                        @if ($isAuthorDeleted)
                                            <x-hint-bubble text="Dieses Mitglied hat sein Konto aufgelöst. Alle persönlichen Daten wurden gelöscht, der Beitrag bleibt aber anonym erhalten, damit das Gespräch sinnvoll lesbar bleibt.">
                                                <span tabindex="0" class="px-3 py-0.5 rounded-full bg-parchment text-ink font-bold text-xs border border-borderdark cursor-help">
                                                    DSGVO-Anonymisiert
                                                </span>
                                            </x-hint-bubble>
                                        @elseif ($isStaffPost)
                                            <x-hint-bubble text="Eine „Gute Seele des Stübchens“ begleitet die Tische ehrenamtlich, hilft bei Fragen und achtet auf unseren herzlichen Umgangston.">
                                                <span tabindex="0" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sagelight text-sagedark font-bold text-xs border-2 border-sage cursor-help">
                                                    🕯️ Gute Seele des Stübchens
                                                </span>
                                            </x-hint-bubble>
                                        @endif
                                    </div>

                                    <span class="text-sm {{ $isOwnPost ? 'text-amberdark font-bold' : 'text-inkmuted' }} block">
                                        @if ($isAuthorDeleted)
                                            Konto auf eigenen Wunsch aufgelöst
                                        @elseif ($isOwnPost)
                                            Deine eigene Wortmeldung
                                        @elseif ($isStaffPost)
                                            Begleitung am Plaudertisch
                                        @else
                                            Mitglied im Stübchen
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <span class="text-sm font-bold text-ink bg-parchment px-3.5 py-1.5 rounded-xl border-2 border-borderwarm">
                                {{ $replyNumber }}. Wortmeldung · {{ $post->created_at->format('d.m.Y, H:i') }} Uhr
                            </span>
                        </div>

                        <div class="text-ink px-1 whitespace-pre-line">{{ $post->body }}</div>

                        @if (auth()->check() && (auth()->user()->can('update', $post) || auth()->user()->can('delete', $post)))
                            <div class="pt-2 flex flex-wrap items-center justify-end gap-3">
                                @can('update', $post)
                                    <x-hint-bubble text="Hier kannst du Tippfehler korrigieren oder deine Wortmeldung noch einmal ergänzen.">
                                        <button type="button"
                                            onclick="window.PlauderStuebchen.openEditModal('{{ route('posts.update', $post) }}', {{ \Illuminate\Support\Js::from($post->body) }}, {{ $post->id }})"
                                            class="btn-3d btn-3d-light px-4 py-2.5 rounded-xl font-bold text-sm">
                                            ✏️ Geschriebenes ausbessern
                                        </button>
                                    </x-hint-bubble>
                                @endcan

                                @can('delete', $post)
                                    <x-hint-bubble text="Entfernt diese Wortmeldung nach einer Sicherheitsabfrage dauerhaft aus der Plauschrunde.">
                                        <button type="button"
                                            onclick="window.PlauderStuebchen.openDeleteModal('{{ route('posts.destroy', $post) }}', 'diese Wortmeldung')"
                                            class="btn-3d btn-3d-terracotta px-4 py-2.5 rounded-xl font-bold text-sm">
                                            🗑️ Wieder vom Tisch nehmen
                                        </button>
                                    </x-hint-bubble>
                                @endcan
                            </div>
                        @endif
                    </article>
                </div>
            @empty
                <div class="card-elevated rounded-3xl p-6 text-center text-inkmuted font-bold">
                    Noch gibt es hier keine weiteren Wortmeldungen. Schreibe gerne als Erste oder Erster deine Gedanken dazu!
                </div>
            @endforelse

            <x-pagination :paginator="$posts" />
        </div>

        @php
            $hasReplyErrors = ! old('_method') && old('form_context') !== 'new_topic' && $errors->has('body');
        @endphp
        <!-- Formular: Neue Wortmeldung verfassen -->
        <div id="schreibbereich" tabindex="-1"
            data-scroll-to-error="{{ $hasReplyErrors ? 'true' : 'false' }}"
            class="card-elevated rounded-3xl p-6 sm:p-8 border-t-8 border-t-sage flex flex-col gap-5">
            <h2 class="text-2xl sm:text-3xl font-bold text-ink">
                ✍️ Deine eigene Wortmeldung auf den Tisch legen
            </h2>

            @if ($topic->is_locked && ! (auth()->user()?->isStaff() ?? false))
                <div class="box-recessed rounded-2xl p-4 text-ink font-bold">
                    📚 Diese Plauschrunde liegt im Erinnerungsalbum und ist abgeschlossen – du kannst alle Beiträge jederzeit in Ruhe nachlesen.
                </div>
            @elseif (auth()->check())
                <div class="box-recessed rounded-2xl p-4 text-sm text-ink">
                    🔒 <strong>Kleiner Sicherheitstipp:</strong> Bitte schreibe niemals deine private Telefonnummer, deine genaue Wohnadresse oder Kontodaten in eine öffentliche Wortmeldung.
                </div>

                <form method="POST" action="{{ route('posts.store', $topic) }}" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" name="form_context" value="reply" />
                    @if ($hasReplyErrors)
                        <x-form-errors />
                    @endif

                    <label for="reply-textarea" class="font-bold text-ink text-lg">
                        Dein Text für diesen Plausch (in das dunklere Schreibfeld tippen):
                    </label>
                    <textarea id="reply-textarea" name="body" rows="4" required
                        placeholder="Hier klicken und ganz in Ruhe deine Gedanken eintippen..."
                        @if ($hasReplyErrors) aria-invalid="true" @endif
                        class="input-well w-full rounded-2xl p-4 font-bold leading-relaxed">{{ $hasReplyErrors ? old('body') : '' }}</textarea>

                    <div id="reply-preview-box" class="hidden bg-sagelight border-2 border-sage rounded-2xl p-5">
                        <span class="text-xs font-bold uppercase tracking-wider text-sagedark block mb-1">
                            👀 Vorschau – So sieht deine Wortmeldung gleich aus (noch nicht abgeschickt):
                        </span>
                        <p id="reply-preview-text" class="text-ink font-bold whitespace-pre-line"></p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <x-hint-bubble text="Zeigt dir vorab ganz unverbindlich, wie dein Text gleich auf dem Tisch aussehen wird – noch bevor andere ihn lesen können.">
                            <button type="button" onclick="window.PlauderStuebchen.toggleReplyPreview()"
                                class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold">
                                👀 Erst einmal in Ruhe anschauen (Vorschau)
                            </button>
                        </x-hint-bubble>

                        <button type="submit"
                            class="btn-3d btn-3d-sage px-6 py-4 rounded-2xl font-bold inline-flex items-center gap-3">
                            <span>📨 Wortmeldung jetzt veröffentlichen</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="box-recessed rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-ink font-bold">
                        Möchtest du deine Gedanken mit an diesen Tisch legen? Melde dich einfach in 1 Schritt an.
                    </p>
                    <button type="button" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                        class="btn-3d btn-3d-sage px-5 py-3 rounded-2xl font-bold">
                        🚪 Ins Stübchen eintreten
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- MODAL 5: PLAUSCHRUNDE & GESCHRIEBENES AUSBESSERN -->
    @auth
        @php
            $hasEditTopicErrors = old('_method') === 'PATCH' && old('edit_target') === 'topic' && ($errors->has('title') || $errors->has('body'));
            $hasEditPostErrors = old('_method') === 'PATCH' && old('edit_target') === 'post' && $errors->has('body');
            $editPostId = $hasEditPostErrors && is_numeric(old('edit_post_id')) ? (int) old('edit_post_id') : null;
        @endphp
        <div id="edit-topic-modal" role="dialog" aria-modal="true" aria-labelledby="edit-topic-modal-title"
            data-open-on-load="{{ $hasEditTopicErrors ? 'true' : 'false' }}"
            class="modal-backdrop{{ $hasEditTopicErrors ? ' is-open' : '' }}">
            <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
                    <h2 id="edit-topic-modal-title" class="text-2xl font-bold text-ink">
                        ✏️ Plauschrunde ausbessern
                    </h2>
                    <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                        ✕ Schließen
                    </button>
                </div>
                <form id="edit-topic-form" method="POST" action="{{ route('topics.update', $topic) }}" class="flex flex-col gap-5">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="edit_target" value="topic" />
                    @if ($hasEditTopicErrors)
                        <x-form-errors />
                    @endif

                    <div>
                        <label for="edit-topic-title" class="font-bold text-ink block mb-1.5">
                            1. Überschrift deines Plauschs:
                        </label>
                        <input type="text" id="edit-topic-title" name="title"
                            value="{{ $hasEditTopicErrors ? old('title', $topic->title) : $topic->title }}" required
                            @if ($hasEditTopicErrors && $errors->has('title')) aria-invalid="true" @endif
                            class="input-well w-full rounded-2xl p-4 font-bold" />
                    </div>

                    <div>
                        <label for="edit-topic-body" class="font-bold text-ink block mb-1.5">
                            2. Deine einleitenden Worte an die Runde:
                        </label>
                        <textarea id="edit-topic-body" name="body" rows="5" required
                            @if ($hasEditTopicErrors && $errors->has('body')) aria-invalid="true" @endif
                            class="input-well w-full rounded-2xl p-4 font-bold">{{ $hasEditTopicErrors ? old('body', $topic->body) : $topic->body }}</textarea>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3">
                        <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold">Abbrechen</button>
                        <button type="submit" class="btn-3d btn-3d-sage px-6 py-3 rounded-xl font-bold">💾 Änderung speichern</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="edit-post-modal" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title"
            data-open-on-load="{{ $hasEditPostErrors ? 'true' : 'false' }}"
            class="modal-backdrop{{ $hasEditPostErrors ? ' is-open' : '' }}">
            <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
                    <h2 id="edit-modal-title" class="text-2xl font-bold text-ink">
                        ✏️ Eigene Wortmeldung ausbessern
                    </h2>
                    <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                        ✕ Schließen
                    </button>
                </div>
                <form id="edit-post-form" method="POST" action="{{ $editPostId ? route('posts.update', $editPostId) : '#' }}" class="flex flex-col gap-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="edit_target" value="post" />
                    <input type="hidden" id="edit-post-id" name="edit_post_id" value="{{ $hasEditPostErrors ? old('edit_post_id') : '' }}" />
                    @if ($hasEditPostErrors)
                        <x-form-errors />
                    @endif
                    <label for="edit-post-textarea" class="sr-only">Wortmeldung ausbessern</label>
                    <textarea id="edit-post-textarea" name="body" rows="4" required
                        @if ($hasEditPostErrors) aria-invalid="true" @endif
                        class="input-well w-full rounded-2xl p-4 font-bold">{{ $hasEditPostErrors ? old('body') : '' }}</textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold">Abbrechen</button>
                        <button type="submit" class="btn-3d btn-3d-sage px-6 py-3 rounded-xl font-bold">💾 Änderung speichern</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 6: SICHERHEITSBESTÄTIGUNG VOR DEM LÖSCHEN -->
        <div id="delete-confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="delete-modal-title" class="modal-backdrop">
            <div class="modal-panel bg-parchment border-4 border-dashed border-terracotta rounded-3xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-terracottalight text-terracotta flex items-center justify-center border-2 border-terracotta shrink-0">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-terracotta block">Kurze Sicherheitsfrage</span>
                        <h2 id="delete-modal-title" class="text-2xl font-bold text-ink mt-1">
                            Beitrag wirklich vom Tisch nehmen?
                        </h2>
                    </div>
                </div>

                <p class="text-ink box-recessed p-4 rounded-2xl font-bold">
                    Wenn du auf „Ja, endgültig vom Tisch nehmen“ klickst, wird <span id="delete-confirm-label">dieser Beitrag</span> aus dem Plausch gelöscht.
                </p>

                <form id="delete-confirm-form" method="POST" action="#" class="flex flex-wrap justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold">
                        ↩️ Nein, lieber behalten
                    </button>
                    <button type="submit" class="btn-3d btn-3d-terracotta px-6 py-3.5 rounded-2xl font-bold">
                        🗑️ Ja, endgültig vom Tisch nehmen
                    </button>
                </form>
            </div>
        </div>
    @endauth
</x-layouts.app>
