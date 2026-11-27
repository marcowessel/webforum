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
