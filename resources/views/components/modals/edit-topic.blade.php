@props(['topic'])

<!-- MODAL 5a: PLAUSCHRUNDE AUSBESSERN -->
@php
    $hasEditTopicErrors = old('_method') === 'PATCH' && old('edit_target') === 'topic' && ($errors->has('title') || $errors->has('body'));
@endphp
<div id="edit-topic-modal" role="dialog" aria-modal="true" aria-labelledby="edit-topic-modal-title"
    data-open-on-load="{{ $hasEditTopicErrors ? 'true' : 'false' }}"
    class="modal-backdrop{{ $hasEditTopicErrors ? ' is-open' : '' }}">
    <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
            <h2 id="edit-topic-modal-title" class="text-2xl font-bold text-ink">
                ✏️ Plauschrunde ausbessern
            </h2>
            <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                ✕ Schließen
            </button>
        </div>
        <form id="edit-topic-form" method="POST" action="{{ route('topics.update', $topic) }}" class="flex flex-col gap-5">
            @csrf
            @method('PATCH')
            <input type="hidden" name="edit_target" value="topic" />
            @if ($hasEditTopicErrors)
                <x-form-errors />
            @endif

            <div>
                <label for="edit-topic-title" class="font-bold text-ink block mb-1.5">
                    1. Überschrift deines Plauschs:
                </label>
                <input type="text" id="edit-topic-title" name="title"
                    value="{{ $hasEditTopicErrors ? old('title', $topic->title) : $topic->title }}" required
                    @if ($hasEditTopicErrors && $errors->has('title')) aria-invalid="true" @endif
                    class="input-well w-full rounded-2xl p-4 font-bold" />
            </div>

            <div>
                <label for="edit-topic-body" class="font-bold text-ink block mb-1.5">
                    2. Deine einleitenden Worte an die Runde:
                </label>
                <textarea id="edit-topic-body" name="body" rows="5" required
                    @if ($hasEditTopicErrors && $errors->has('body')) aria-invalid="true" @endif
                    class="input-well w-full rounded-2xl p-4 font-bold">{{ $hasEditTopicErrors ? old('body', $topic->body) : $topic->body }}</textarea>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold">Abbrechen</button>
                <button type="submit" class="btn-3d btn-3d-sage px-6 py-3 rounded-xl font-bold">💾 Änderung speichern</button>
            </div>
        </form>
    </div>
</div>
