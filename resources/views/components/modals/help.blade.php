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
