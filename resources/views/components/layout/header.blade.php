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
                    <svg class="w-6 h-6 text-amberwarm shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19L8.5 5L14 19M5.2 14H11.8" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12.5C16 11.4 17 10.5 18.5 10.5C20 10.5 21 11.3 21 12.8V19M21 15.2H18.2C16.7 15.2 15.8 16 15.8 17.2C15.8 18.3 16.7 19 18 19C19.5 19 20.5 18.2 21 17.4" />
                    </svg>
                    <span id="current-font-label">Schriftgröße</span>
                </button>
            </x-hint-bubble>

            <!-- 2. Bedienungshilfe-Button -->
            <x-hint-bubble position="bottom" text="Zeigt eine einfache Erklärung aller Knöpfe und sämtlicher Tastaturkürzel im PlauderStübchen.">
                <button type="button" onclick="window.PlauderStuebchen.openModal('help-modal')"
                    class="btn-3d btn-3d-light px-4 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
                    <svg class="w-6 h-6 text-amberwarm shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                    </svg>
                    <span>Bedienungshilfe</span>
                    <kbd aria-label="Taste Fragezeichen drücken">?</kbd>
                </button>
            </x-hint-bubble>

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
                            <svg class="sort-chevron w-5 h-5 text-amberwarm shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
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
                                <svg class="w-5 h-5 text-amberwarm shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <span>Für heute verabschieden</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <x-hint-bubble position="bottom" text="Melde dich an oder richte dir in nur 1 Schritt kostenlos deinen eigenen Platz im Stübchen ein.">
                    <button type="button" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                        class="btn-3d btn-3d-sage px-5 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Ins Stübchen eintreten</span>
                    </button>
                </x-hint-bubble>
            @endauth
        </div>
    </div>
</header>
