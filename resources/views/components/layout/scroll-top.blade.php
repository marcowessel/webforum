<!-- SCHWEBENDER „NACH OBEN“-BUTTON UNTEN RECHTS -->
<div id="scroll-top-wrapper"
    class="fixed bottom-5 right-5 z-40 transition-all duration-200 opacity-0 translate-y-3 pointer-events-none">
    <x-hint-bubble position="top" text="Bringt dich mit einem Klick wieder ganz nach oben an den Anfang der Seite.">
        <button id="scroll-top-btn" type="button" onclick="window.PlauderStuebchen.scrollToTop()" tabindex="-1" aria-hidden="true"
            aria-label="Nach oben zum Seitenanfang scrollen"
            class="btn-3d btn-3d-amber px-5 py-3 min-h-[54px] rounded-2xl font-bold flex items-center gap-2.5 text-base whitespace-nowrap">
            <x-icons.arrow-up class="w-6 h-6" />
            <span>Nach oben</span>
        </button>
    </x-hint-bubble>
</div>
