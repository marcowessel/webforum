@props(['topic', 'showTable' => false])

<article class="card-elevated rounded-[1.25rem] px-5 py-4 flex flex-col gap-[0.45rem]">
    <!-- Obere Leiste: optionales Plaudertisch-Etikett + Kaffeetassen (+ Status-Badge) links | Wortmeldungen & Zeit rechts -->
    <div class="flex flex-wrap items-center justify-start gap-2 mb-[0.35rem]">
        @if ($showTable && $topic->category)
            <x-table-tag :category="$topic->category" variant="card" />
        @endif

        <x-hint-bubble text="Zeigt die Wertschätzung der Runde – also wie viele Kaffeetassen für diesen Plausch gehoben wurden.">
            <span tabindex="0" class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-xl bg-sagelight text-sagedark font-bold text-sm border-2 border-sage cursor-help">
                ☕ {{ $topic->score }} {{ abs($topic->score) === 1 ? 'Kaffeetasse' : 'Kaffeetassen' }}
            </span>
        </x-hint-bubble>

        @if ($topic->is_pinned)
            <x-hint-bubble text="Ein „Herzensplausch“ ist ein besonders wertvolles Thema, das von der Guten Seele des Stübchens hervorgehoben wird.">
                <span tabindex="0"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-xl bg-amberlight text-amberdark font-bold text-sm border-2 border-amberwarm cursor-help">
                    💛 Herzensplausch
                </span>
            </x-hint-bubble>
        @elseif ($topic->is_locked)
            <x-hint-bubble text="„Im Erinnerungsalbum“ bedeutet: Dieser Plausch ist abgeschlossen. Du kannst alle Beiträge in Ruhe nachlesen, aber keine neuen Antworten mehr anfügen.">
                <span tabindex="0"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-xl bg-parchment text-ink font-bold text-sm border-2 border-stone-700 cursor-help">
                    📚 Im Erinnerungsalbum
                </span>
            </x-hint-bubble>
        @endif

        @php
            $activityLabel = $topic->last_activity_at?->diffForHumans() ?? $topic->created_at->diffForHumans();
            $activityParts = preg_split('/(\d+(?::\d+)?)/', $activityLabel, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$activityLabel];
        @endphp

        <span class="ml-auto text-sm font-bold text-ink bg-recessed px-3.5 py-1 rounded-xl border border-borderwarm">
            <strong class="text-amberwarm font-extrabold">{{ $topic->posts_count ?? 0 }}</strong>
            {{ ($topic->posts_count ?? 0) === 1 ? 'Wortmeldung' : 'Wortmeldungen' }} · @foreach ($activityParts as $part)@if (preg_match('/^\d+(?::\d+)?$/', $part) === 1)<strong class="text-amberwarm font-extrabold">{{ $part }}</strong>@else{{ $part }}@endif{{ '' }}@endforeach
        </span>
    </div>

    <h3 class="text-[1.28rem] leading-[1.3] font-bold text-ink">
        <a href="{{ route('topics.show', $topic) }}" class="hover:text-amberwarm underline decoration-2 underline-offset-4">
            {{ $topic->title }}
        </a>
    </h3>

    <p class="text-[0.94rem] leading-[1.45] text-inkmuted">
        {{ \Illuminate\Support\Str::limit($topic->body, 175) }}
    </p>

    <div class="pt-1 flex flex-wrap items-center justify-between gap-3">
        <span class="inline-flex items-center gap-2.5 text-sm font-bold text-ink">
            <span class="w-8 h-8 rounded-full {{ $topic->user?->isStaff() || ($topic->user_id !== null && $topic->user_id % 2 === 0) ? 'bg-sage border-sagedark' : 'bg-amberwarm border-amberdark' }} text-parchment font-bold text-xs flex items-center justify-center border-2 shrink-0" aria-hidden="true">
                {{ $topic->authorInitials() }}
            </span>
            <span><span class="font-normal text-inkmuted">von</span> <strong>{{ $topic->authorDisplayName() }}</strong></span>
        </span>

        <a href="{{ route('topics.show', $topic) }}"
            class="group btn-3d btn-3d-amber px-5 py-2.5 rounded-xl font-bold text-sm inline-flex items-center gap-2 no-underline">
            <span>Mitlesen</span>
            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
