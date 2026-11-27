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

        @php
            $currentUser = auth()->user();
            $canUpdateTopic = $currentUser?->can('update', $topic) ?? false;
            $canDeleteTopic = $currentUser?->can('delete', $topic) ?? false;
            $canPinTopic = $currentUser?->can('pin', $topic) ?? false;
            $canLockTopic = $currentUser?->can('lock', $topic) ?? false;
            $canUnlockTopic = $currentUser?->can('unlock', $topic) ?? false;
            $showArchivedStaffHint = $topic->is_locked && ($currentUser?->isStaff() ?? false) && ! $canUnlockTopic;
            $hasTopicActionMenu = $canUpdateTopic || $canDeleteTopic || $canPinTopic || $canLockTopic || $canUnlockTopic || $showArchivedStaffHint;
        @endphp

        <!-- Gemeinsame Karte: Farbige Meta-Leiste (glatt ohne Deckenmuster/Naht) + Titel & Eröffnungsbeitrag -->
        <article class="{{ $topic->is_locked ? 'card-erinnerungsalbum' : ($topic->is_pinned ? 'card-herzensplausch' : 'card-elevated') }} rounded-3xl flex flex-col">
            <div class="{{ $theme['cloth'] }} rounded-t-[calc(1.5rem-3px)] px-6 sm:px-8 py-3.5 border-b-2 border-ink/20 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <x-table-tag :category="$topic->category" />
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
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span id="reply-counter"
                        class="inline-flex items-center gap-1.5 text-sm font-bold {{ $theme['stats'] }} text-parchment px-3.5 py-1 rounded-lg border border-parchment/35 shadow-2xs whitespace-nowrap">
                        <strong class="text-amberlight font-extrabold">{{ $posts->total() }}</strong> {{ $posts->total() === 1 ? 'Wortmeldung' : 'Wortmeldungen' }}
                    </span>

                    @if ($hasTopicActionMenu)
                        <div class="sort-dropdown relative" id="topic-actions-dropdown">
                            <x-hint-bubble position="bottom" text="Öffnet weitere Möglichkeiten für diese Plauschrunde (z. B. Ausbessern, Entfernen oder Begleitung am Tisch).">
                                <button type="button" onclick="window.PlauderStuebchen.toggleSortDropdown(this)"
                                    aria-haspopup="menu" aria-expanded="false"
                                    aria-label="Aktionen für diese Plauschrunde öffnen"
                                    class="sort-dropdown-btn btn-3d btn-3d-light mb-[5px] px-4 py-2 min-h-[44px] rounded-xl font-bold text-sm inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                                    <span>⚙️ Verwalten</span>
                                    <x-icons.chevron-down class="sort-chevron w-4 h-4 text-amberwarm transition-transform duration-200" />
                                </button>
                            </x-hint-bubble>

                            <div role="menu"
                                class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-[260px] w-max max-w-[90vw] rounded-xl border-2 border-borderwarm bg-[#F4E9D8] text-ink shadow-xl p-2 flex flex-col gap-1 z-30">
                                @if ($canUpdateTopic)
                                    <button type="button" role="menuitem"
                                        onclick="window.PlauderStuebchen.openEditTopicModal('{{ route('topics.update', $topic) }}', {{ \Illuminate\Support\Js::from($topic->title) }}, {{ \Illuminate\Support\Js::from($topic->body) }})"
                                        class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-ink hover:bg-canvas transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                        <span>✏️ Plauschrunde ausbessern</span>
                                    </button>
                                @endif

                                @if ($canPinTopic)
                                    <form method="POST" action="{{ route('topics.pin', $topic) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" role="menuitem" aria-pressed="{{ $topic->is_pinned ? 'true' : 'false' }}"
                                            class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-ink hover:bg-canvas transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                            <span>{{ $topic->is_pinned ? '💛 Herzensplausch lösen' : '💛 Als Herzensplausch anheften' }}</span>
                                        </button>
                                    </form>
                                @endif

                                @if ($canLockTopic)
                                    <button type="button" role="menuitem"
                                        onclick="window.PlauderStuebchen.openModal('archive-confirm-modal')"
                                        class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-ink hover:bg-canvas transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                        <span>📚 Ins Erinnerungsalbum legen</span>
                                    </button>
                                @endif

                                @if ($canUnlockTopic)
                                    <form method="POST" action="{{ route('topics.unlock', $topic) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" role="menuitem"
                                            class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-sagedark hover:bg-sagelight transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                            <span>🔓 Aus Erinnerungsalbum holen</span>
                                        </button>
                                    </form>
                                @elseif ($showArchivedStaffHint)
                                    <x-hint-bubble position="left" class="w-full" text="Bereits abgeschlossen – nur die Stübchen-Verwaltung (Admin) kann diese Runde wieder öffnen.">
                                        <span role="menuitem" aria-disabled="true" tabindex="0"
                                            class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-inkmuted opacity-55 cursor-not-allowed flex items-center gap-2.5 whitespace-nowrap">
                                            <span>📚 Im Erinnerungsalbum</span>
                                        </span>
                                    </x-hint-bubble>
                                @endif

                                @if ($canDeleteTopic)
                                    <div class="border-t border-borderwarm/60 my-1"></div>
                                    <button type="button" role="menuitem"
                                        onclick="window.PlauderStuebchen.openDeleteModal('{{ route('topics.destroy', $topic) }}', 'diese gesamte Plauschrunde')"
                                        class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-terracotta hover:bg-terracotta hover:text-parchment transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                        <span>🗑️ Plauschrunde entfernen</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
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

                <div id="opening-post-actions" class="pt-2 opening-actions-responsive">
                    <x-vote-capsule :model="$topic" :route="route('topics.vote', $topic)" :user-vote="$topicUserVote" orientation="horizontal" :locked="$topic->is_locked" />

                    @if (! $topic->is_locked)
                        <div class="opening-actions-buttons">
                            <x-hint-bubble text="Bringt dich sanft nach unten zum Schreibfeld, um deine eigenen Gedanken in diese Runde zu legen.">
                                <a href="#schreibbereich" data-smooth-scroll
                                    class="btn-3d btn-3d-amber px-5 py-2.5 rounded-xl font-bold inline-flex items-center gap-2 text-sm no-underline">
                                    <span>✍️ Eigene Wortmeldung dazuschreiben</span>
                                </a>
                            </x-hint-bubble>
                        </div>
                    @endif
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
                    <x-vote-capsule :model="$post" :route="route('posts.vote', $post)" :user-vote="$userVotes[$post->id] ?? null" orientation="vertical" :locked="$topic->is_locked" />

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

                            @php
                                $canUpdatePost = $currentUser?->can('update', $post) ?? false;
                                $canDeletePost = $currentUser?->can('delete', $post) ?? false;
                            @endphp

                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="text-sm font-bold text-ink bg-parchment px-3.5 py-1.5 rounded-xl border-2 border-borderwarm">
                                    {{ $replyNumber }}. Wortmeldung · {{ $post->created_at->format('d.m.Y, H:i') }} Uhr
                                </span>

                                @if ($canUpdatePost || $canDeletePost)
                                    <div class="sort-dropdown relative">
                                        <x-hint-bubble position="bottom" text="Öffnet Möglichkeiten zum Ausbessern oder Entfernen dieser Wortmeldung.">
                                            <button type="button" onclick="window.PlauderStuebchen.toggleSortDropdown(this)"
                                                aria-haspopup="menu" aria-expanded="false"
                                                aria-label="Aktionen für die {{ $replyNumber }}. Wortmeldung öffnen"
                                                class="sort-dropdown-btn btn-3d btn-3d-light mb-[5px] px-4 py-2 min-h-[44px] rounded-xl font-bold text-sm inline-flex items-center gap-2 whitespace-nowrap cursor-pointer">
                                                <span>⚙️ Verwalten</span>
                                                <x-icons.chevron-down class="sort-chevron w-4 h-4 text-amberwarm transition-transform duration-200" />
                                            </button>
                                        </x-hint-bubble>

                                        <div role="menu"
                                            class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-[250px] w-max max-w-[90vw] rounded-xl border-2 border-borderwarm bg-[#F4E9D8] text-ink shadow-xl p-2 flex flex-col gap-1 z-30">
                                            @if ($canUpdatePost)
                                                <button type="button" role="menuitem"
                                                    onclick="window.PlauderStuebchen.openEditModal('{{ route('posts.update', $post) }}', {{ \Illuminate\Support\Js::from($post->body) }}, {{ $post->id }})"
                                                    class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-ink hover:bg-canvas transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                                    <span>✏️ Geschriebenes ausbessern</span>
                                                </button>
                                            @endif

                                            @if ($canDeletePost)
                                                @if ($canUpdatePost)
                                                    <div class="border-t border-borderwarm/60 my-1"></div>
                                                @endif
                                                <button type="button" role="menuitem"
                                                    onclick="window.PlauderStuebchen.openDeleteModal('{{ route('posts.destroy', $post) }}', 'diese Wortmeldung')"
                                                    class="w-full text-left px-3.5 py-2.5 rounded-lg font-bold text-sm text-terracotta hover:bg-terracotta hover:text-parchment transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                                    <span>🗑️ Wortmeldung entfernen</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="text-ink px-1 whitespace-pre-line">{{ $post->body }}</div>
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
        @if ($topic->is_locked)
            <div id="schreibbereich" tabindex="-1" class="card-elevated rounded-3xl p-5 sm:p-6">
                <div class="box-recessed rounded-2xl p-4 text-ink font-bold">
                    📚 Diese Plauschrunde liegt im Erinnerungsalbum und ist abgeschlossen – du kannst alle Beiträge jederzeit in Ruhe nachlesen.
                </div>
            </div>
        @else
            <!-- Formular: Neue Wortmeldung verfassen -->
            <div id="schreibbereich" tabindex="-1"
                data-scroll-to-error="{{ $hasReplyErrors ? 'true' : 'false' }}"
                class="card-elevated rounded-3xl p-6 sm:p-8 border-t-8 border-t-sage flex flex-col gap-5">
                <h2 class="text-2xl sm:text-3xl font-bold text-ink">
                    ✍️ Deine eigene Wortmeldung auf den Tisch legen
                </h2>

                @if (auth()->check())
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
        @endif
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
                        <x-icons.exclamation-triangle class="w-8 h-8" />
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

        <!-- MODAL 7: SICHERHEITSBESTÄTIGUNG VOR DEM ARCHIVIEREN (NUR BEGLEITUNG) -->
        @can('lock', $topic)
            <div id="archive-confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="archive-modal-title" class="modal-backdrop">
                <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-amberlight text-amberdark flex items-center justify-center border-2 border-amberwarm shrink-0">
                            <x-icons.book-open class="w-8 h-8" />
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amberdark block">Kurze Sicherheitsfrage</span>
                            <h2 id="archive-modal-title" class="text-2xl font-bold text-ink mt-1">
                                Plauschrunde ins Erinnerungsalbum legen?
                            </h2>
                        </div>
                    </div>

                    <p class="text-ink box-recessed p-4 rounded-2xl font-bold">
                        Danach ist diese Runde abgeschlossen: Mitglieder können alle Wortmeldungen weiter in Ruhe lesen, aber keine neuen Antworten mehr schreiben. Nur die Stübchen-Verwaltung (Admin) kann die Runde später wieder öffnen.
                    </p>

                    <form method="POST" action="{{ route('topics.lock', $topic) }}" class="flex flex-wrap justify-end gap-3">
                        @csrf
                        @method('PATCH')
                        <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold">
                            ↩️ Nein, noch offen lassen
                        </button>
                        <button type="submit" class="btn-3d btn-3d-amber px-6 py-3.5 rounded-2xl font-bold">
                            📚 Ja, ins Erinnerungsalbum legen
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    @endauth
</x-layouts.app>
