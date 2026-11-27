@props(['topic'])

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
