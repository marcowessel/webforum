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
