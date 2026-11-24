@props(['title' => 'Das PlauderStübchen – Gemütlich plaudern von Tisch zu Tisch', 'activeCategory' => null])

<!DOCTYPE html>
<html lang="de" class="font-scale-normal">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-home-url="{{ route('home') }}" class="min-h-screen flex flex-col selection:bg-amberlight selection:text-ink">
    <a href="#hauptinhalt" data-smooth-scroll class="skip-link">
        Direkt zum Inhalt springen
    </a>

    <!-- SCHWEBENDER „NACH OBEN“-BUTTON UNTEN RECHTS -->
    <div id="scroll-top-wrapper"
        class="fixed bottom-5 right-5 z-40 transition-all duration-200 opacity-0 translate-y-3 pointer-events-none">
        <div class="hint-wrapper">
            <button id="scroll-top-btn" type="button" onclick="window.PlauderStuebchen.scrollToTop()" tabindex="-1" aria-hidden="true"
                aria-label="Nach oben zum Seitenanfang scrollen"
                class="btn-3d btn-3d-amber px-5 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5V4.5m0 0l-6.75 6.75M12 4.5l6.75 6.75" />
                </svg>
                <span>Nach oben</span>
            </button>
            <div class="hint-bubble" style="left: auto; right: 0; transform: translateY(4px);" role="tooltip">
                Bringt dich mit einem Klick wieder ganz nach oben an den Anfang der Seite.
            </div>
        </div>
    </div>

    <!-- RECHTSGEBUNDENES AUTO-HIDE STATUS-TOAST -->
    <div id="toast-container" aria-live="polite" role="status"
        class="{{ session('status') ? '' : 'hidden ' }}fixed top-20 right-5 z-50 max-w-md w-[calc(100vw-2.5rem)] transition-all duration-300 transform translate-x-0 opacity-100">
        <div id="toast-box"
            class="bg-parchment border-l-8 border-2 border-sage text-ink rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-4 sm:p-5 flex items-start gap-3.5">
                <div id="toast-icon"
                    class="w-10 h-10 rounded-full bg-sage text-parchment flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <div class="flex-1 text-sm">
                    <p id="toast-title" class="font-bold text-sagedark text-base leading-snug">
                        Mitteilung aus dem Stübchen
                    </p>
                    <p id="toast-message" class="text-ink mt-1 leading-relaxed">
                        {{ session('status') }}
                    </p>
                </div>
                <button type="button" onclick="window.PlauderStuebchen.hideToast()" aria-label="Meldung schließen"
                    class="btn-3d btn-3d-light px-2.5 py-1 rounded-lg font-bold text-xs shrink-0">
                    ✕
                </button>
            </div>
            <div class="h-1.5 w-full bg-recessed">
                <div id="toast-bar" class="h-full bg-sage toast-progress"></div>
            </div>
        </div>
    </div>

    <!-- KOMPAKTER 1-ZEILEN-HEADER -->
    <header class="bg-parchment border-b-4 border-borderdark shadow-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap lg:flex-nowrap items-center justify-between gap-4">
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
                    @php
                        $headerUserInitials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <div class="sort-dropdown relative">
                        <x-hint-bubble position="bottom" text="Hallo {{ auth()->user()->name }}! Hier kannst du dich für heute verabschieden.">
                            <button type="button" onclick="window.PlauderStuebchen.toggleSortDropdown(this)" aria-haspopup="menu" aria-expanded="false"
                                aria-label="Hallo {{ auth()->user()->name }}, Konto-Menü öffnen"
                                class="sort-dropdown-btn btn-3d btn-3d-light px-3.5 py-1.5 min-h-[54px] rounded-2xl font-bold text-base flex items-center justify-between gap-2.5 whitespace-nowrap cursor-pointer">
                                <span class="w-9 h-9 rounded-xl {{ auth()->user()->isStaff() ? 'bg-sage border-sagedark' : 'bg-amberwarm border-amberdark' }} text-parchment font-editorial font-bold text-sm flex items-center justify-center border-2 shrink-0 shadow-xs" aria-hidden="true">
                                    {{ $headerUserInitials }}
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

    <!-- HAUPTINHALT -->
    <main id="hauptinhalt" tabindex="-1" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex flex-col gap-6">
        @if ($errors->any() || $errors->login->any())
            <div role="alert" aria-live="assertive"
                class="bg-terracottalight border-3 border-terracotta text-terracottadark rounded-2xl p-5 font-bold flex flex-col gap-2 shadow-md">
                <div class="flex items-center gap-2">
                    <span class="text-2xl shrink-0" aria-hidden="true">⚠️</span>
                    <span>Bitte schau kurz noch einmal über deine Eingaben:</span>
                </div>
                <ul class="list-disc list-inside text-base font-normal">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    @foreach ($errors->login->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- FUSSZEILE -->
    <footer class="bg-parchment border-t-4 border-borderdark mt-16 py-8 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-inkmuted">
            <div>
                <strong class="text-ink text-base block">Das PlauderStübchen · Unser herzlicher Treffpunkt im Netz</strong>
                <span>Ruhig, übersichtlich und barrierearm gestaltet (WCAG AAA) · Ohne Eile, ohne Fachchinesisch.</span>
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <button type="button" onclick="window.PlauderStuebchen.openModal('font-modal')"
                    class="underline font-bold text-amberdark hover:text-ink cursor-pointer">
                    Schriftgröße anpassen
                </button>
                <button type="button" onclick="window.PlauderStuebchen.openModal('help-modal')"
                    class="inline-flex items-center gap-2 underline font-bold text-amberdark hover:text-ink cursor-pointer">
                    <span>Bedienungshilfe &amp; Tastenkürzel</span>
                    <kbd aria-label="Taste Fragezeichen">?</kbd>
                </button>
            </div>
        </div>
    </footer>

    <!-- MODAL 1: SCHRIFTGRÖSSE ANPASSEN -->
    <div id="font-modal" role="dialog" aria-modal="true" aria-labelledby="font-modal-title" class="modal-backdrop">
        <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-6">
            <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-13 h-13 p-2.5 rounded-2xl bg-amberlight text-amberdark flex items-center justify-center border-2 border-amberwarm shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19L8.5 5L14 19M5.2 14H11.8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12.5C16 11.4 17 10.5 18.5 10.5C20 10.5 21 11.3 21 12.8V19M21 15.2H18.2C16.7 15.2 15.8 16 15.8 17.2C15.8 18.3 16.7 19 18 19C19.5 19 20.5 18.2 21 17.4" />
                        </svg>
                    </div>
                    <div>
                        <h2 id="font-modal-title" class="text-2xl sm:text-3xl font-bold text-ink">
                            Schriftgröße wählen
                        </h2>
                        <span class="text-sm text-inkmuted">Passt sofort alle Texte im gesamten Stübchen an</span>
                    </div>
                </div>
                <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                    ✕ Schließen
                </button>
            </div>

            <div class="flex flex-col gap-4">
                <button type="button" onclick="window.PlauderStuebchen.applyFontScale('normal', true)" id="btn-font-normal"
                    class="btn-3d btn-3d-amber w-full text-left p-5 rounded-2xl flex items-center justify-between">
                    <div>
                        <span class="font-bold text-lg block">Standard</span>
                        <span class="text-sm opacity-95">Unsere gut lesbare Ausgangsgröße</span>
                    </div>
                    <span class="font-badge font-bold text-sm px-3.5 py-1.5 rounded-xl bg-parchment text-ink border border-borderdark">Aktiv</span>
                </button>

                <button type="button" onclick="window.PlauderStuebchen.applyFontScale('large', true)" id="btn-font-large"
                    class="btn-3d btn-3d-light w-full text-left p-5 rounded-2xl flex items-center justify-between">
                    <div>
                        <span class="font-bold text-xl block">Groß</span>
                        <span class="text-sm opacity-90">Deutlich vergrößerte Schrift für noch entspannteres Lesen</span>
                    </div>
                    <span class="font-badge font-bold text-sm px-3.5 py-1.5 rounded-xl bg-parchment text-ink border border-borderdark">Auswählen</span>
                </button>

                <button type="button" onclick="window.PlauderStuebchen.applyFontScale('xlarge', true)" id="btn-font-xlarge"
                    class="btn-3d btn-3d-light w-full text-left p-5 rounded-2xl flex items-center justify-between">
                    <div>
                        <span class="font-bold text-2xl block">Sehr groß</span>
                        <span class="text-sm opacity-90">Maximale Vergrößerung bei voller Übersicht</span>
                    </div>
                    <span class="font-badge font-bold text-sm px-3.5 py-1.5 rounded-xl bg-parchment text-ink border border-borderdark">Auswählen</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 2: 1-SCHRITT-BEITRITT & EINTRETEN -->
    @guest
        <div id="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title" class="modal-backdrop">
            <div class="modal-panel bg-recessed border-4 border-borderdark rounded-3xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amberdark block">Herzlich willkommen an der Stübchen-Tür</span>
                        <h2 id="auth-modal-title" class="text-2xl sm:text-3xl font-bold text-ink mt-0.5">
                            Ins PlauderStübchen eintreten
                        </h2>
                    </div>
                    <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold shrink-0">
                        ✕ Schließen
                    </button>
                </div>

                <div>
                    <div class="auth-tab-bar" role="tablist" aria-label="Wähle zwischen Neuanmeldung und Mitglieder-Login">
                        <button type="button" role="tab" aria-selected="true" aria-controls="form-register" id="tab-auth-register"
                            onclick="window.PlauderStuebchen.switchAuthTab('register')" class="auth-tab-btn is-active-sage text-center">
                            <span class="text-lg sm:text-xl font-bold block">🌸 Neu hier?<br> (Kostenlos beitreten)</span>
                        </button>
                        
                        <button type="button" role="tab" aria-selected="false" aria-controls="form-login" id="tab-auth-login"
                            onclick="window.PlauderStuebchen.switchAuthTab('login')" class="auth-tab-btn is-inactive text-center">
                            <span class="text-lg sm:text-xl font-bold block">🔑 Bereits Mitglied? (Anmelden)</span>
                        </button>
                    </div>

                    <div id="auth-tab-sheet" class="auth-tab-panel">
                        <!-- Formular A: 1-Schritt-Beitritt -->
                        <form id="form-register" role="tabpanel" aria-labelledby="tab-auth-register"
                            method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                            @csrf
                            <div class="bg-sagelight border-2 border-sage p-4 rounded-2xl text-sm text-ink">
                                <strong class="text-sagedark block text-base">🌸 Für neue Gäste: In 1 Schritt eigenen Platz einrichten</strong>
                                <span>Keine Rätselbilder, keine Bestätigungs-E-Mails und keine Pflicht zum echten Nachnamen. Nach einem Klick bist du direkt dabei!</span>
                            </div>

                            <div>
                                <label for="reg-name" class="font-bold text-ink block mb-1">1. Dein Rufname im Stübchen:</label>
                                <span class="text-xs text-inkmuted block mb-2">Vorname oder Spitzname genügt (z. B. „Gartenfreund Hans")</span>
                                <input type="text" id="reg-name" name="name" value="{{ old('name') }}" placeholder="z. B. Kräuterfee Martha" required
                                    autocomplete="nickname"
                                    class="input-well w-full rounded-xl p-3.5 font-bold" />
                            </div>

                            <div>
                                <label for="reg-email" class="font-bold text-ink block mb-1">2. Deine E-Mail-Adresse:</label>
                                <span class="text-xs text-inkmuted block mb-2">Bleibt für andere unsichtbar (nur für dein Konto)</span>
                                <input type="email" id="reg-email" name="email" value="{{ old('email') }}" placeholder="martha@beispiel.test" required
                                    autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false"
                                    class="input-well w-full rounded-xl p-3.5 font-bold" />
                            </div>

                            <div>
                                <label for="reg-pass" class="font-bold text-ink block mb-1">3. Dein persönliches Passwort:</label>
                                <span class="text-xs text-inkmuted block mb-2">Mindestens 8 Zeichen. Du kannst es sichtbar schalten, um Tippfehler sofort zu sehen:</span>
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-0">
                                    <input type="password" id="reg-pass" name="password" placeholder="z. B. Birke-Tasse-Sonne-Wald-47" required
                                        autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                        class="input-well flex-1 rounded-xl sm:rounded-l-xl sm:rounded-r-none sm:border-r-0 sm:mt-[5px] p-3.5 font-bold" />
                                    <button type="button" data-password-toggle="reg-pass" aria-pressed="false" aria-label="Passwort anzeigen"
                                        onclick="window.PlauderStuebchen.togglePasswordVisibility('reg-pass', this)"
                                        class="btn-3d btn-3d-light px-4 py-3 rounded-xl sm:rounded-r-xl sm:rounded-l-none sm:mb-[5px] sm:min-w-[9.5rem] text-center font-bold text-sm shrink-0">
                                        👁️ Anzeigen
                                    </button>
                                </div>
                                <div class="mt-3">
                                    <button type="button" onclick="window.PlauderStuebchen.suggestPassphrase('reg-pass')"
                                        class="btn-3d btn-3d-amber px-4 py-3 rounded-xl font-bold text-sm">
                                        🎲 Passwort vorschlagen
                                    </button>
                                    <p class="text-xs text-inkmuted mt-2 leading-relaxed">
                                        💡 <strong>Tipp:</strong> Du kannst diesen Vorschlag einfach übernehmen oder nach Wunsch leicht abwandeln – zum Beispiel noch ein eigenes Lieblingswort dranhängen.
                                    </p>
                                </div>
                            </div>

                            <label class="flex items-center gap-3.5 box-recessed p-4 rounded-2xl cursor-pointer">
                                <input type="checkbox" name="remember" value="1" checked class="w-6 h-6 accent-sage shrink-0" />
                                <span class="font-bold text-base text-ink">
                                    Für meinen nächsten Besuch angemeldet bleiben <span class="font-normal text-inkmuted text-sm">(empfohlen am eigenen Computer zu Hause – spart das erneute Eintippen)</span>
                                </span>
                            </label>

                            <button type="submit" class="btn-3d btn-3d-sage w-full py-4 rounded-2xl font-bold text-lg">
                                🌸 Jetzt kostenlos eintreten &amp; mitschreiben
                            </button>
                        </form>

                        <!-- Formular B: Login für bestehende Mitglieder -->
                        <form id="form-login" role="tabpanel" aria-labelledby="tab-auth-login"
                            method="POST" action="{{ route('login') }}" class="hidden flex flex-col gap-5">
                            @csrf
                            <div class="bg-amberlight border-2 border-amberwarm p-4 rounded-2xl text-sm text-ink">
                                <strong class="text-amberdark block text-base">🔑 Für bekannte Gesichter mit vorhandenem Konto</strong>
                                <span>Trage hier einfach deine bekannte E-Mail-Adresse und dein Passwort ein.</span>
                            </div>

                            <div>
                                <label for="login-email" class="font-bold text-ink block mb-1.5">1. Deine E-Mail-Adresse:</label>
                                <input type="email" id="login-email" name="email" value="{{ old('email') }}" required
                                    autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false"
                                    class="input-well w-full rounded-xl p-3.5 font-bold" />
                            </div>

                            <div>
                                <label for="login-pass" class="font-bold text-ink block mb-1.5">2. Dein persönliches Passwort:</label>
                                <div class="flex flex-col sm:flex-row gap-2 sm:gap-0">
                                    <input type="password" id="login-pass" name="password" required
                                        autocomplete="current-password" autocapitalize="none" spellcheck="false"
                                        class="input-well flex-1 rounded-xl sm:rounded-l-xl sm:rounded-r-none sm:border-r-0 sm:mt-[5px] p-3.5 font-bold" />
                                    <button type="button" data-password-toggle="login-pass" aria-pressed="false" aria-label="Passwort anzeigen"
                                        onclick="window.PlauderStuebchen.togglePasswordVisibility('login-pass', this)"
                                        class="btn-3d btn-3d-light px-4 py-3 rounded-xl sm:rounded-r-xl sm:rounded-l-none sm:mb-[5px] sm:min-w-[9.5rem] text-center font-bold text-sm shrink-0">
                                        👁️ Anzeigen
                                    </button>
                                </div>
                            </div>

                            <label class="flex items-center gap-3.5 box-recessed p-4 rounded-2xl cursor-pointer">
                                <input type="checkbox" name="remember" value="1" checked class="w-6 h-6 accent-amberwarm shrink-0" />
                                <span class="font-bold text-base text-ink">
                                    Für meinen nächsten Besuch angemeldet bleiben <span class="font-normal text-inkmuted text-sm">(spart beim nächsten Mal das Eintippen des Passworts)</span>
                                </span>
                            </label>

                            <button type="submit" class="btn-3d btn-3d-amber w-full py-4 rounded-2xl font-bold text-lg">
                                🔑 Jetzt ins Stübchen eintreten
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    <!-- MODAL 3: BEDIENUNGSHILFE -->
    <div id="help-modal" role="dialog" aria-modal="true" aria-labelledby="help-modal-title" class="modal-backdrop">
        <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-6">
            <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
                <div>
                    <h2 id="help-modal-title" class="text-2xl sm:text-3xl font-bold text-ink">
                        ❓ Bedienungshilfe &amp; alle Tastenkürzel
                    </h2>
                    <p class="text-sm text-inkmuted mt-1">
                        Der kleine Pfeil <strong class="text-amberdark">↓</strong> über jedem dunklen Tastensymbol zeigt an: Diese Taste auf deiner Tastatur herunterdrücken.
                    </p>
                </div>
                <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold shrink-0">
                    ✕ Schließen
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-ink">
                <div class="box-recessed p-5 rounded-2xl flex flex-col justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-xl text-amberdark mb-2">1. Ruhige Fenster &amp; Tische</h3>
                        <p class="text-base leading-relaxed">
                            Jeder unserer <strong>12 Plaudertische</strong> hat oben eine eigene farbige Tischdecke. Wenn du auf <strong>„An diesen Tisch setzen"</strong> klickst, siehst du alle Pläusche an diesem Tisch.
                        </p>
                        <p class="text-base leading-relaxed mt-3">
                            Wenn sich ein Fenster öffnet, kannst du jederzeit <strong>außerhalb auf den abgedunkelten Rand</strong> klicken, um es wieder zu schließen.
                        </p>
                    </div>
                    <div class="bg-parchment p-3.5 rounded-xl border border-borderwarm text-sm">
                        💡 <strong>Tipp:</strong> Halte den Mauszeiger kurz ruhig über einen Knopf, um einen erklärenden Hinweis zu lesen.
                    </div>
                </div>

                <div class="box-recessed p-5 rounded-2xl">
                    <h3 class="font-bold text-xl text-amberdark mb-3">2. Alle Tastaturkürzel im Überblick</h3>
                    <ul class="space-y-3.5 text-base">
                        <li class="flex items-center justify-between border-b border-borderwarm/60 pb-2.5">
                            <span>Diese Bedienungshilfe öffnen:</span>
                            <kbd>?</kbd>
                        </li>
                        <li class="flex items-center justify-between border-b border-borderwarm/60 pb-2.5">
                            <span>Geöffnetes Fenster schließen:</span>
                            <kbd>Esc</kbd>
                        </li>
                        <li class="flex items-center justify-between border-b border-borderwarm/60 pb-2.5">
                            <span>Neuen Plausch beginnen:</span>
                            <span class="kbd-combo"><kbd>Alt</kbd><span class="kbd-plus">+</span><kbd>N</kbd></span>
                        </li>
                        <li class="flex items-center justify-between border-b border-borderwarm/60 pb-2.5">
                            <span>Zur Startseite (12 Tische):</span>
                            <span class="kbd-combo"><kbd>Alt</kbd><span class="kbd-plus">+</span><kbd>1</kbd></span>
                        </li>
                        <li class="flex items-center justify-between border-b border-borderwarm/60 pb-2.5">
                            <span>Direkt zum Antwortfeld springen:</span>
                            <span class="kbd-combo"><kbd>Alt</kbd><span class="kbd-plus">+</span><kbd>A</kbd></span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span>Von Knopf zu Knopf wandern:</span>
                            <kbd>Tab</kbd>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-amber px-6 py-3.5 rounded-2xl font-bold">
                    Verstanden, zurück zum Stübchen
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 4: NEUEN PLAUSCH BEGINNEN (GLOBAL AUF STARTSEITE & TISCH-SEITE) -->
    @auth
        <div id="new-topic-modal" role="dialog" aria-modal="true" aria-labelledby="new-topic-title" class="modal-backdrop">
            <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
                    <h2 id="new-topic-title" class="text-2xl sm:text-3xl font-bold text-ink">
                        ✨ Neuen Plausch beginnen
                    </h2>
                    <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                        ✕ Abbrechen
                    </button>
                </div>

                <form method="POST" action="{{ $activeCategory ? route('topics.store', $activeCategory) : route('topics.store.global') }}" class="flex flex-col gap-5">
                    @csrf
                    @if (! $activeCategory)
                        <div>
                            <label for="topic-table-select" class="font-bold text-ink block mb-1.5">
                                1. An welchem der 12 Plaudertische möchtest du Platz nehmen?
                            </label>
                            <select id="topic-table-select" name="category_id" class="input-well w-full rounded-2xl p-4 font-bold">
                                @foreach ($navCategories as $navCat)
                                    <option value="{{ $navCat->id }}" @selected(old('category_id') == $navCat->id)>
                                        Nr. {{ $navCat->sort_order }}: {{ $navCat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label for="topic-heading" class="font-bold text-ink block mb-1.5">
                            {{ $activeCategory ? '1.' : '2.' }} Überschrift deines Plauschs (in das dunklere Feld tippen):
                        </label>
                        <input type="text" id="topic-heading" name="title" value="{{ old('title') }}" required
                            placeholder="z. B.: Wer kennt noch Omas Rezept für eingemachte Mirabellen?"
                            class="input-well w-full rounded-2xl p-4 font-bold" />
                    </div>

                    <div>
                        <label for="topic-body" class="font-bold text-ink block mb-1.5">
                            {{ $activeCategory ? '2.' : '3.' }} Deine einleitenden Worte an die Runde:
                        </label>
                        <textarea id="topic-body" name="body" rows="4" required
                            placeholder="Erzähle ganz in Ruhe, worüber du plaudern möchtest..."
                            class="input-well w-full rounded-2xl p-4 font-bold">{{ old('body') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold">
                            Lieber doch nicht
                        </button>
                        <button type="submit" class="btn-3d btn-3d-sage px-6 py-3.5 rounded-2xl font-bold">
                            ✨ Plausch jetzt auf den Tisch legen
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if (! old('_method') && ($errors->has('title') || $errors->has('category_id') || $errors->has('body')))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.PlauderStuebchen.openModal('new-topic-modal');
                });
            </script>
        @endif
    @endauth

    @guest
        @if ($errors->login->any())
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.PlauderStuebchen.openModal('auth-modal');
                    window.PlauderStuebchen.switchAuthTab('login');
                });
            </script>
        @elseif ($errors->has('name') || $errors->has('email') || $errors->has('password'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.PlauderStuebchen.openModal('auth-modal');
                    window.PlauderStuebchen.switchAuthTab('register');
                });
            </script>
        @endif
    @endguest
</body>
</html>
