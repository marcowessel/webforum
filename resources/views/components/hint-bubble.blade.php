@props([
    'text',
    'position' => 'top',
])

@php
    $normalizedPosition = in_array($position, ['top', 'bottom', 'left', 'right'], true) ? $position : 'top';
    $positionClass = "hint-{$normalizedPosition}";
@endphp

<div data-hint-position="{{ $normalizedPosition }}" {{ $attributes->merge(['class' => "hint-wrapper {$positionClass}"]) }}>
    {{ $slot }}
    <div class="hint-bubble" role="tooltip">
        {{ $text }}
    </div>
</div>
