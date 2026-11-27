<x-layouts.app title="Das PlauderStübchen – Gemütlich plaudern von Tisch zu Tisch">
    <section id="view-home" class="flex flex-col gap-9" aria-labelledby="heading-home">
        <!-- Schicht 1 (Helle Karte #FFFDF9) auf Schicht 0 (Dunkler Hintergrund #D6C0A3) -->
        <div class="card-elevated rounded-3xl p-6 sm:p-8 border-t-8 border-t-amberwarm flex flex-col gap-6">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="space-y-2 max-w-3xl">
                    <span class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-amberdark">
                        <x-icons.heart class="w-5 h-5 text-amberwarm" />
                        Die gute Stube im Internet · Frei lesbar für alle Gäste
                    </span>
                    <h1 id="heading-home" class="text-3xl sm:text-4xl font-bold text-ink">
                        An welchen Plaudertisch möchtest du dich heute setzen?
                    </h1>
                    <p class="text-inkmuted">
                        Wähle einen unserer <strong>12 gemütlichen Plaudertische</strong> aus, um in Ruhe mitzulesen, oder eröffne einen eigenen Plausch.
                    </p>
                </div>

                <x-hint-bubble class="shrink-0 self-start lg:self-end" text="Öffnet ein übersichtliches Fenster, um ein neues Gesprächsthema an einem Tisch zu eröffnen.">
                    <button type="button"
                        onclick="window.PlauderStuebchen.openModal('{{ auth()->check() ? 'new-topic-modal' : 'auth-modal' }}')"
                        class="btn-3d btn-3d-amber px-6 py-4 rounded-2xl font-bold flex items-center gap-2.5">
                        <x-icons.plus class="w-6 h-6" />
                        <span>Neuen Plausch beginnen</span>
                    </button>
                </x-hint-bubble>
            </div>

            <x-search-form input-id="search-input" />
        </div>

        <!-- 2-SPALTEN-GRID ALLER 12 PLAUDERTISCHE -->
        <div id="tables-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-10" role="list" aria-label="Unsere 12 Plaudertische">
            @foreach ($categories as $category)
                <x-table-card :category="$category" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
