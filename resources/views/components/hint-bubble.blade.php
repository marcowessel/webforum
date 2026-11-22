@props([
    'text',
    'position' => 'top',
])

@php
    $positionClass = match ($position) {
        'bottom' => 'hint-bottom',
        'right' => 'hint-right',
        default => '',
    };
@endphp

<div {{ $attributes->merge(['class' => "hint-wrapper {$positionClass}"]) }}>
    {{ $slot }}
    <div class="hint-bubble" role="tooltip">
        {{ $text }}
    </div>
</div>
