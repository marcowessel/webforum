@props(['activeCategory' => null, 'navCategories' => collect()])

<!-- MODAL 4: NEUEN PLAUSCH BEGINNEN (GLOBAL AUF STARTSEITE & TISCH-SEITE) -->
@php
    $hasNewTopicErrors = old('form_context') === 'new_topic'
        || (! old('_method') && old('form_context') !== 'reply' && ($errors->has('title') || $errors->has('category_id')));
@endphp
<div id="new-topic-modal" role="dialog" aria-modal="true" aria-labelledby="new-topic-title"
    data-open-on-load="{{ $hasNewTopicErrors ? 'true' : 'false' }}"
    class="modal-backdrop{{ $hasNewTopicErrors ? ' is-open' : '' }}">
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
            <input type="hidden" name="form_context" value="new_topic" />
            @if ($hasNewTopicErrors)
                <x-form-errors />
            @endif

            @if (! $activeCategory)
                <div>
                    <label for="topic-table-select" class="font-bold text-ink block mb-1.5">
                        1. An welchem der 12 Plaudertische möchtest du Platz nehmen?
                    </label>
                    <select id="topic-table-select" name="category_id"
                        @if ($hasNewTopicErrors && $errors->has('category_id')) aria-invalid="true" @endif
                        class="input-well w-full rounded-2xl p-4 font-bold">
                        @foreach ($navCategories as $navCat)
                            <option value="{{ $navCat->id }}" @selected($hasNewTopicErrors && old('category_id') == $navCat->id)>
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
                <input type="text" id="topic-heading" name="title" value="{{ $hasNewTopicErrors ? old('title') : '' }}" required
                    placeholder="z. B.: Wer kennt noch Omas Rezept für eingemachte Mirabellen?"
                    @if ($hasNewTopicErrors && $errors->has('title')) aria-invalid="true" @endif
                    class="input-well w-full rounded-2xl p-4 font-bold" />
            </div>

            <div>
                <label for="topic-body" class="font-bold text-ink block mb-1.5">
                    {{ $activeCategory ? '2.' : '3.' }} Deine einleitenden Worte an die Runde:
                </label>
                <textarea id="topic-body" name="body" rows="4" required
                    placeholder="Erzähle ganz in Ruhe, worüber du plaudern möchtest..."
                    @if ($hasNewTopicErrors && $errors->has('body')) aria-invalid="true" @endif
                    class="input-well w-full rounded-2xl p-4 font-bold">{{ $hasNewTopicErrors ? old('body') : '' }}</textarea>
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
