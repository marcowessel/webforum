@props(['minimal' => false])

<!-- KOMPAKTER 1-ZEILEN-HEADER -->
<header class="bg-parchment border-b-4 border-borderdark shadow-md">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap lg:flex-nowrap items-center justify-between gap-4">
        <x-hint-bubble position="bottom" class="shrink-0" text="Hier kehrst du zurück zur großen Übersicht mit allen 12 Plaudertischen.">
            <a href="{{ route('home') }}" class="group flex items-center gap-3.5 text-left no-underline shrink-0">
                <div id="header-logo-box"
                    class="w-14 h-14 p-1.5 rounded-2xl bg-amberwarm text-parchment flex items-center justify-center shrink-0 shadow-md border-2 border-amberdark group-hover:bg-amberdark transition-colors">
                    <x-brand-logo class="w-13 h-13" />
                </div>
                <div>
                    <span class="font-editorial text-2xl sm:text-3xl font-bold text-ink block leading-none tracking-tight">
                        Das PlauderStübchen
                    </span>
                    <span class="text-sm sm:text-base text-inkmuted font-normal block mt-1">
                        Gemütlich plaudern von Tisch zu Tisch
                    </span>
                </div>
            </a>
        </x-hint-bubble>

        <div class="flex flex-wrap sm:flex-nowrap items-end justify-end gap-3 ml-auto shrink-0">
            <!-- 1. Schriftgröße-Button -->
            <x-hint-bubble position="bottom" text="Passt die Textgröße im gesamten Stübchen bequem an deine Augen an.">
                <button type="button" onclick="window.PlauderStuebchen.openModal('font-modal')"
                    class="btn-3d btn-3d-light px-4 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2 text-base whitespace-nowrap">
                    <x-icons.font-size class="w-6 h-6 text-amberwarm" />
                    <span id="current-font-label">Schriftgröße</span>
                </button>
            </x-hint-bubble>

            <!-- 2. Bedienungshilfe-Button -->
            <x-hint-bubble position="bottom" text="Zeigt eine einfache Erklärung aller Knöpfe und sämtlicher Tastaturkürzel im PlauderStübchen.">
                <button type="button" onclick="window.PlauderStuebchen.openModal('help-modal')"
                    class="btn-3d btn-3d-light px-4 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
                    <x-icons.question-circle class="w-6 h-6 text-amberwarm" />
                    <span>Bedienungshilfe</span>
                    <kbd aria-label="Taste Fragezeichen drücken">?</kbd>
                </button>
            </x-hint-bubble>

            @unless ($minimal)
                <!-- 3. Ins Stübchen eintreten / Angemeldet -->
                @auth
                    <div class="sort-dropdown relative">
                        <x-hint-bubble position="bottom" text="Hallo {{ auth()->user()->name }}! Hier kannst du dich für heute verabschieden.">
                            <button type="button" onclick="window.PlauderStuebchen.toggleSortDropdown(this)" aria-haspopup="menu" aria-expanded="false"
                                aria-label="Hallo {{ auth()->user()->name }}, Konto-Menü öffnen"
                                class="sort-dropdown-btn btn-3d btn-3d-light px-3.5 py-1.5 min-h-[54px] rounded-2xl font-bold text-base flex items-center justify-between gap-2.5 whitespace-nowrap cursor-pointer">
                                <span class="w-9 h-9 rounded-xl {{ auth()->user()->isStaff() ? 'bg-sage border-sagedark' : 'bg-amberwarm border-amberdark' }} text-parchment font-editorial font-bold text-sm flex items-center justify-center border-2 shrink-0 shadow-xs" aria-hidden="true">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <x-icons.chevron-down class="sort-chevron w-5 h-5 text-amberwarm transition-transform duration-200" />
                            </button>
                        </x-hint-bubble>
                        <div role="menu"
                            class="sort-dropdown-menu hidden absolute right-0 mt-2 min-w-[220px] w-max rounded-xl border-2 border-borderwarm bg-[#F4E9D8] shadow-xl p-2 flex flex-col gap-1.5 z-30">
                            <div class="px-3 py-2 text-xs text-inkmuted border-b border-borderwarm/50">
                                Schön, dass du da bist, <strong class="text-ink block text-sm">{{ auth()->user()->name }}</strong>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" role="menuitem"
                                    class="w-full text-left px-3 py-2.5 rounded-lg font-bold text-sm text-ink hover:bg-canvas transition-colors flex items-center gap-2.5 whitespace-nowrap cursor-pointer">
                                    <x-icons.door-enter class="w-5 h-5 text-amberwarm" />
                                    <span>Für heute verabschieden</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <x-hint-bubble position="bottom" text="Melde dich an oder richte dir in nur 1 Schritt kostenlos deinen eigenen Platz im Stübchen ein.">
                        <button type="button" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                            class="btn-3d btn-3d-sage px-5 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
                            <x-icons.door-enter class="w-6 h-6" />
                            <span>Ins Stübchen eintreten</span>
                        </button>
                    </x-hint-bubble>
                @endauth
            @endunless
        </div>
    </div>
</header>
