<!-- RECHTSGEBUNDENES AUTO-HIDE STATUS-TOAST -->
<div id="toast-container" aria-live="polite" role="status"
    class="{{ session('status') ? '' : 'hidden ' }}fixed top-20 right-5 z-50 max-w-md w-[calc(100vw-2.5rem)] transition-all duration-300 transform translate-x-0 opacity-100">
    <div id="toast-box"
        class="bg-parchment border-l-8 border-2 border-sage text-ink rounded-2xl shadow-2xl overflow-hidden">
        <div class="p-4 sm:p-5 flex items-start gap-3.5">
            <div id="toast-icon"
                class="w-10 h-10 rounded-full bg-sage text-parchment flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
            </div>
            <div class="flex-1 text-sm">
                <p id="toast-title" class="font-bold text-sagedark text-base leading-snug">
                    Mitteilung aus dem Stübchen
                </p>
                <p id="toast-message" class="text-ink mt-1 leading-relaxed">
                    {{ session('status') }}
                </p>
            </div>
            <button type="button" onclick="window.PlauderStuebchen.hideToast()" aria-label="Meldung schließen"
                class="btn-3d btn-3d-light px-2.5 py-1 rounded-lg font-bold text-xs shrink-0">
                ✕
            </button>
        </div>
        <div class="h-1.5 w-full bg-recessed">
            <div id="toast-bar" class="h-full bg-sage toast-progress"></div>
        </div>
    </div>
</div>
