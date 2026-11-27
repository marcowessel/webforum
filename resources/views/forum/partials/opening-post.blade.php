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
                        class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-[260px] w-max max-w-[90vw] rounded-xl border-2 bg-[#F4E9D8] text-ink p-2 flex flex-col gap-1 z-30">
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
