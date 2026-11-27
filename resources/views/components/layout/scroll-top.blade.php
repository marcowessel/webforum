<!-- SCHWEBENDER „NACH OBEN“-BUTTON UNTEN RECHTS -->
<div id="scroll-top-wrapper"
    class="fixed bottom-5 right-5 z-40 transition-all duration-200 opacity-0 translate-y-3 pointer-events-none">
    <div class="hint-wrapper">
        <button id="scroll-top-btn" type="button" onclick="window.PlauderStuebchen.scrollToTop()" tabindex="-1" aria-hidden="true"
            aria-label="Nach oben zum Seitenanfang scrollen"
            class="btn-3d btn-3d-amber px-5 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5V4.5m0 0l-6.75 6.75M12 4.5l6.75 6.75" />
            </svg>
            <span>Nach oben</span>
        </button>
        <div class="hint-bubble" style="left: auto; right: 0; transform: translateY(4px);" role="tooltip">
            Bringt dich mit einem Klick wieder ganz nach oben an den Anfang der Seite.
        </div>
    </div>
</div>
