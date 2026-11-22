@props([
    'id',
    'title',
    'role' => 'dialog',
    'maxWidth' => 'max-w-xl',
])

<div
    id="{{ $id }}"
    role="{{ $role }}"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    class="modal-backdrop"
>
    <div class="modal-panel w-full {{ $maxWidth }} bg-parchment border-4 border-borderdark rounded-3xl p-6 sm:p-8 flex flex-col gap-5">
        <div class="flex items-start justify-between gap-4 border-b-2 border-recessed pb-4">
            <h2 id="{{ $id }}-title" class="text-2xl sm:text-3xl font-bold text-ink">
                {{ $title }}
            </h2>
            <button
                type="button"
                onclick="window.PlauderStuebchen.closeAllModals()"
                class="btn-3d btn-3d-light px-3.5 py-2 rounded-xl font-bold text-base shrink-0"
                aria-label="Fenster schließen"
            >
                ✕ Schließen
            </button>
        </div>

        {{ $slot }}
    </div>
</div>
