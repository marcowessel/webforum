@props([
    'model',
    'route',
    'userVote' => null,
    'orientation' => 'vertical',
    'locked' => false,
])

@php
    $isUp = $userVote === 1;
    $isDown = $userVote === -1;
    $scoreSign = $model->score > 0 ? 'positive' : ($model->score < 0 ? 'negative' : 'neutral');
    $formattedScore = $model->score > 0 ? '+' . $model->score : ($model->score < 0 ? '−' . abs($model->score) : '0');
    $coffeeCount = $model->helpful_count ?? max(0, $model->score);
    $chairCount = max(0, $coffeeCount - $model->score);
    $lockedHint = 'Dieser Plausch liegt im Erinnerungsalbum – Wertschätzungen sind abgeschlossen.';
@endphp

@if ($orientation === 'horizontal')
    <div class="vote-column vote-horizontal-capsule" role="group" aria-label="Wertschätzung für Eröffnungsbeitrag">
        <x-hint-bubble text="{{ $locked ? $lockedHint : 'Drückt deine freundliche Wertschätzung und Zustimmung für diese Wortmeldung aus.' }}">
            @if ($locked)
                <button type="button" data-vote="up" disabled aria-disabled="true"
                    class="btn-3d {{ $isUp ? 'btn-3d-sage' : 'btn-3d-light' }} px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                    <span>☕ <span class="vote-label">Kaffeetasse heben</span></span>
                </button>
            @elseif (auth()->check())
                <form method="POST" action="{{ $route }}">
                    @csrf
                    <input type="hidden" name="value" value="1">
                    <button type="submit" data-vote="up" aria-pressed="{{ $isUp ? 'true' : 'false' }}"
                        class="btn-3d {{ $isUp ? 'btn-3d-sage' : 'btn-3d-light' }} px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                        <span>☕ <span class="vote-label">Kaffeetasse heben</span></span>
                    </button>
                </form>
            @else
                <button type="button" data-vote="up" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                    class="btn-3d btn-3d-light px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                    <span>☕ <span class="vote-label">Kaffeetasse heben</span></span>
                </button>
            @endif
        </x-hint-bubble>

        <span class="vote-score" data-sign="{{ $scoreSign }}" aria-label="Aktuelle Wertschätzung: {{ $formattedScore }}">
            {{ $formattedScore }}
        </span>

        <x-hint-bubble text="{{ $locked ? $lockedHint : 'Sanfter Hinweis, falls ein Beitrag einmal weniger zum Thema des Tisches passt.' }}">
            @if ($locked)
                <button type="button" data-vote="down" disabled aria-disabled="true"
                    class="btn-3d {{ $isDown ? 'btn-3d-terracotta' : 'btn-3d-light' }} px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                    <span>🪑 <span class="vote-label">Passt weniger an diesen Tisch</span></span>
                </button>
            @elseif (auth()->check())
                <form method="POST" action="{{ $route }}">
                    @csrf
                    <input type="hidden" name="value" value="-1">
                    <button type="submit" data-vote="down" aria-pressed="{{ $isDown ? 'true' : 'false' }}"
                        class="btn-3d {{ $isDown ? 'btn-3d-terracotta' : 'btn-3d-light' }} px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                        <span>🪑 <span class="vote-label">Passt weniger an diesen Tisch</span></span>
                    </button>
                </form>
            @else
                <button type="button" data-vote="down" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                    class="btn-3d btn-3d-light px-4 py-2.5 font-bold inline-flex items-center gap-2 text-sm">
                    <span>🪑 <span class="vote-label">Passt weniger an diesen Tisch</span></span>
                </button>
            @endif
        </x-hint-bubble>
    </div>
@else
    <div class="vote-column vote-side shrink-0" role="group" aria-label="Wertschätzung für Wortmeldung">
        <div class="vote-item vote-item-up">
            <span class="vote-count vote-count-up">
                <span class="coffee-count">{{ $coffeeCount }}</span><span class="sr-only"> gehobene Kaffeetassen</span>
            </span>
            <x-hint-bubble position="right" text="{{ $locked ? $lockedHint : ($isUp ? 'Kaffeetasse wieder absetzen (Zustimmung zurücknehmen)' : 'Kaffeetasse heben (Zustimmung)') }}">
                @if ($locked)
                    <button type="button" data-vote="up" disabled aria-disabled="true"
                        aria-label="{{ $lockedHint }}"
                        class="btn-3d {{ $isUp ? 'btn-3d-sage' : 'btn-3d-light' }} vote-btn inline-flex items-center justify-center">
                        <span class="vote-icon" aria-hidden="true">☕</span>
                    </button>
                @elseif (auth()->check())
                    <form method="POST" action="{{ $route }}">
                        @csrf
                        <input type="hidden" name="value" value="1">
                        <button type="submit" data-vote="up" aria-pressed="{{ $isUp ? 'true' : 'false' }}"
                            aria-label="{{ $isUp ? 'Kaffeetasse wieder absetzen (Zustimmung zurücknehmen)' : 'Kaffeetasse heben (Zustimmung)' }}"
                            class="btn-3d {{ $isUp ? 'btn-3d-sage' : 'btn-3d-light' }} vote-btn inline-flex items-center justify-center">
                            <span class="vote-icon" aria-hidden="true">☕</span>
                        </button>
                    </form>
                @else
                    <button type="button" data-vote="up" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                        aria-label="Kaffeetasse heben (Zustimmung)"
                        class="btn-3d btn-3d-light vote-btn inline-flex items-center justify-center">
                        <span class="vote-icon" aria-hidden="true">☕</span>
                    </button>
                @endif
            </x-hint-bubble>
        </div>

        <span class="vote-score" data-sign="{{ $scoreSign }}" aria-hidden="true">{{ $formattedScore }}</span>

        <div class="vote-item vote-item-down">
            <x-hint-bubble position="right" text="{{ $locked ? $lockedHint : ($isDown ? '„Passt weniger“ wieder zurücknehmen' : 'Passt weniger an diesen Tisch') }}">
                @if ($locked)
                    <button type="button" data-vote="down" disabled aria-disabled="true"
                        aria-label="{{ $lockedHint }}"
                        class="btn-3d {{ $isDown ? 'btn-3d-terracotta' : 'btn-3d-light' }} vote-btn inline-flex items-center justify-center">
                        <span class="vote-icon" aria-hidden="true">🪑</span>
                    </button>
                @elseif (auth()->check())
                    <form method="POST" action="{{ $route }}">
                        @csrf
                        <input type="hidden" name="value" value="-1">
                        <button type="submit" data-vote="down" aria-pressed="{{ $isDown ? 'true' : 'false' }}"
                            aria-label="{{ $isDown ? '„Passt weniger“ wieder zurücknehmen' : 'Passt weniger an diesen Tisch' }}"
                            class="btn-3d {{ $isDown ? 'btn-3d-terracotta' : 'btn-3d-light' }} vote-btn inline-flex items-center justify-center">
                            <span class="vote-icon" aria-hidden="true">🪑</span>
                        </button>
                    </form>
                @else
                    <button type="button" data-vote="down" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                        aria-label="Passt weniger an diesen Tisch"
                        class="btn-3d btn-3d-light vote-btn inline-flex items-center justify-center">
                        <span class="vote-icon" aria-hidden="true">🪑</span>
                    </button>
                @endif
            </x-hint-bubble>
            <span class="vote-count vote-count-down">
                <span class="chair-count">{{ $chairCount }}</span><span class="sr-only"> Hinweise „passt weniger“</span>
            </span>
        </div>
    </div>
@endif
