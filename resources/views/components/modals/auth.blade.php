<!-- MODAL 2: 1-SCHRITT-BEITRITT & EINTRETEN -->
@php
    $hasLoginErrors = $errors->login->any();
    $hasRegisterErrors = $errors->has('name') || $errors->has('password');
    $authErrorTab = $hasLoginErrors ? 'login' : ($hasRegisterErrors ? 'register' : '');
    $isLoginError = $authErrorTab === 'login';
@endphp
<div id="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title"
    data-auth-error-tab="{{ $authErrorTab }}"
    class="modal-backdrop{{ $authErrorTab !== '' ? ' is-open' : '' }}">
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
                <button type="button" role="tab" aria-selected="{{ $isLoginError ? 'false' : 'true' }}" aria-controls="form-register" id="tab-auth-register"
                    onclick="window.PlauderStuebchen.switchAuthTab('register')" class="auth-tab-btn {{ $isLoginError ? 'is-inactive' : 'is-active-sage' }} text-center">
                    <span class="text-lg sm:text-xl font-bold block">🌸 Neu hier?<br> (Kostenlos beitreten)</span>
                </button>

                <button type="button" role="tab" aria-selected="{{ $isLoginError ? 'true' : 'false' }}" aria-controls="form-login" id="tab-auth-login"
                    onclick="window.PlauderStuebchen.switchAuthTab('login')" class="auth-tab-btn {{ $isLoginError ? 'is-active-amber' : 'is-inactive' }} text-center">
                    <span class="text-lg sm:text-xl font-bold block">🔑 Bereits Mitglied? (Anmelden)</span>
                </button>
            </div>

            <div id="auth-tab-sheet" class="auth-tab-panel" style="border-color: {{ $isLoginError ? '#B45309' : '#266344' }};">
                <!-- Formular A: 1-Schritt-Beitritt -->
                <form id="form-register" role="tabpanel" aria-labelledby="tab-auth-register"
                    method="POST" action="{{ route('register') }}" class="{{ $isLoginError ? 'hidden ' : '' }}flex flex-col gap-4">
                    @csrf
                    <x-form-errors />

                    <div class="bg-sagelight border-2 border-sage p-3.5 rounded-2xl text-sm text-ink">
                        <strong class="text-sagedark block text-base">🌸 Für neue Gäste: In 1 Schritt eigenen Platz einrichten</strong>
                        <span>Keine E-Mail-Adresse, keine Rätselbilder und keine Pflicht zum echten Nachnamen. Nach einem Klick bist du direkt dabei!</span>
                    </div>

                    <div>
                        <label for="reg-name" class="font-bold text-ink block mb-1">1. Dein Rufname im Stübchen:</label>
                        <span class="text-xs text-inkmuted block mb-1.5">Frei wählbarer Spitzname – nur Buchstaben (auch Ä, Ö, Ü, ß) und Zahlen, ohne Leer- oder Sonderzeichen (z. B. „GartenfreundHans“)</span>
                        <input type="text" id="reg-name" name="name" value="{{ $hasLoginErrors ? '' : old('name') }}" placeholder="z. B. KräuterfeeMartha" required
                            autocomplete="username"
                            @if ($errors->has('name')) aria-invalid="true" @endif
                            class="input-well w-full rounded-xl p-3.5 font-bold" />
                        <div class="mt-2.5 flex flex-col sm:flex-row sm:items-center gap-3">
                            <button type="button" onclick="window.PlauderStuebchen.suggestNickname('reg-name')"
                                class="btn-3d btn-3d-amber px-4 py-3 rounded-xl font-bold text-sm shrink-0">
                                🎲 Rufnamen vorschlagen
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="reg-pass" class="font-bold text-ink block mb-1">2. Dein persönliches Passwort:</label>
                        <span class="text-xs text-inkmuted block mb-1.5">Mindestens 8 Zeichen. Du kannst es sichtbar schalten, um Tippfehler sofort zu sehen:</span>
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-0">
                            <input type="password" id="reg-pass" name="password" placeholder="z. B. Birke-Tasse-Sonne-Wald-47" required
                                autocomplete="new-password" autocapitalize="none" spellcheck="false"
                                @if ($errors->has('password')) aria-invalid="true" @endif
                                class="input-well flex-1 rounded-xl sm:rounded-l-xl sm:rounded-r-none sm:border-r-0 sm:mt-[5px] p-3.5 font-bold" />
                            <button type="button" data-password-toggle="reg-pass" aria-pressed="false" aria-label="Passwort anzeigen"
                                onclick="window.PlauderStuebchen.togglePasswordVisibility('reg-pass', this)"
                                class="btn-3d btn-3d-light px-4 py-3 rounded-xl sm:rounded-r-xl sm:rounded-l-none sm:mb-[5px] sm:min-w-[11rem] text-center font-bold text-sm shrink-0">
                                👁️ Anzeigen
                            </button>
                        </div>
                        <div class="mt-2.5 flex flex-col sm:flex-row sm:items-center gap-3">
                            <button type="button" onclick="window.PlauderStuebchen.suggestPassphrase('reg-pass')"
                                class="btn-3d btn-3d-amber px-4 py-3 rounded-xl font-bold text-sm shrink-0">
                                🎲 Passwort vorschlagen
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-3.5 box-recessed p-4 rounded-2xl cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(! $hasRegisterErrors || old('remember')) class="w-6 h-6 accent-sage shrink-0" />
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
                    method="POST" action="{{ route('login') }}" class="{{ $isLoginError ? '' : 'hidden ' }}flex flex-col gap-5">
                    @csrf
                    <x-form-errors bag="login" />

                    <div class="bg-amberlight border-2 border-amberwarm p-4 rounded-2xl text-sm text-ink">
                        <strong class="text-amberdark block text-base">🔑 Für bekannte Gesichter mit vorhandenem Konto</strong>
                        <span>Trage hier einfach deinen bekannten Rufnamen und dein Passwort ein.</span>
                    </div>

                    <div>
                        <label for="login-name" class="font-bold text-ink block mb-1.5">1. Dein Rufname im Stübchen:</label>
                        <input type="text" id="login-name" name="name" value="{{ $hasLoginErrors ? old('name') : '' }}" placeholder="z. B. GartenfreundHans" required
                            autocomplete="username"
                            @if ($errors->login->has('name')) aria-invalid="true" @endif
                            class="input-well w-full rounded-xl p-3.5 font-bold" />
                    </div>

                    <div>
                        <label for="login-pass" class="font-bold text-ink block mb-1.5">2. Dein persönliches Passwort:</label>
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-0">
                            <input type="password" id="login-pass" name="password" required
                                autocomplete="current-password" autocapitalize="none" spellcheck="false"
                                @if ($errors->login->has('password')) aria-invalid="true" @endif
                                class="input-well flex-1 rounded-xl sm:rounded-l-xl sm:rounded-r-none sm:border-r-0 sm:mt-[5px] p-3.5 font-bold" />
                            <button type="button" data-password-toggle="login-pass" aria-pressed="false" aria-label="Passwort anzeigen"
                                onclick="window.PlauderStuebchen.togglePasswordVisibility('login-pass', this)"
                                class="btn-3d btn-3d-light px-4 py-3 rounded-xl sm:rounded-r-xl sm:rounded-l-none sm:mb-[5px] sm:min-w-[9.5rem] text-center font-bold text-sm shrink-0">
                                👁️ Anzeigen
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-3.5 box-recessed p-4 rounded-2xl cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(! $hasLoginErrors || old('remember')) class="w-6 h-6 accent-amberwarm shrink-0" />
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
