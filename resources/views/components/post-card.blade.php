@props(['post', 'topic', 'replyNumber', 'userVote' => null])

@php
    $currentUser = auth()->user();
    $isAuthorDeleted = $post->user === null;
    $isStaffPost = $post->user?->isStaff() ?? false;
    $isOwnPost = auth()->check() && $post->user_id === auth()->id();
    $cardBorder = match (true) {
        $isOwnPost => 'border-l-8 border-l-amberwarm',
        $isStaffPost => 'border-l-8 border-l-sage',
        default => '',
    };
    $canUpdatePost = $currentUser?->can('update', $post) ?? false;
    $canDeletePost = $currentUser?->can('delete', $post) ?? false;
@endphp

<div id="post-{{ $post->id }}" class="flex flex-col sm:flex-row items-stretch sm:items-start gap-3 sm:gap-4">
    <x-vote-capsule :model="$post" :route="route('posts.vote', $post)" :user-vote="$userVote" orientation="vertical" :locked="$topic->is_locked" />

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
                            class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-[250px] w-max max-w-[90vw] rounded-xl border-2 bg-[#F4E9D8] text-ink p-2 flex flex-col gap-1 z-30">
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
