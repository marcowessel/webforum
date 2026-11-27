<!-- MODAL 5b: EIGENE WORTMELDUNG AUSBESSERN -->
@php
    $hasEditPostErrors = old('_method') === 'PATCH' && old('edit_target') === 'post' && $errors->has('body');
    $editPostId = $hasEditPostErrors && is_numeric(old('edit_post_id')) ? (int) old('edit_post_id') : null;
@endphp
<div id="edit-post-modal" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title"
    data-open-on-load="{{ $hasEditPostErrors ? 'true' : 'false' }}"
    class="modal-backdrop{{ $hasEditPostErrors ? ' is-open' : '' }}">
    <div class="modal-panel bg-parchment border-4 border-amberwarm rounded-3xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
            <h2 id="edit-modal-title" class="text-2xl font-bold text-ink">
                ✏️ Eigene Wortmeldung ausbessern
            </h2>
            <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-4 py-2 rounded-xl font-bold">
                ✕ Schließen
            </button>
        </div>
        <form id="edit-post-form" method="POST" action="{{ $editPostId ? route('posts.update', $editPostId) : '#' }}" class="flex flex-col gap-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="edit_target" value="post" />
            <input type="hidden" id="edit-post-id" name="edit_post_id" value="{{ $hasEditPostErrors ? old('edit_post_id') : '' }}" />
            @if ($hasEditPostErrors)
                <x-form-errors />
            @endif
            <label for="edit-post-textarea" class="sr-only">Wortmeldung ausbessern</label>
            <textarea id="edit-post-textarea" name="body" rows="4" required
                @if ($hasEditPostErrors) aria-invalid="true" @endif
                class="input-well w-full rounded-2xl p-4 font-bold">{{ $hasEditPostErrors ? old('body') : '' }}</textarea>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="window.PlauderStuebchen.closeAllModals()" class="btn-3d btn-3d-light px-5 py-3 rounded-xl font-bold">Abbrechen</button>
                <button type="submit" class="btn-3d btn-3d-sage px-6 py-3 rounded-xl font-bold">💾 Änderung speichern</button>
            </div>
        </form>
    </div>
</div>
