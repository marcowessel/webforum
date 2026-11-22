@props(['category', 'variant' => 'cloth'])

@php
    $outerClasses = $variant === 'card'
        ? 'rounded-xl border-2 border-borderwarm shadow-2xs'
        : 'rounded-lg border border-ink/25 shadow-xs';
    $innerClasses = $variant === 'card' ? 'rounded-lg' : 'rounded-md';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-stretch p-0.5 bg-parchment text-sm font-bold whitespace-nowrap {$outerClasses}"]) }}>
    <span class="inline-flex items-stretch overflow-hidden {{ $innerClasses }}">
        <span class="bg-ink text-amberlight px-2.5 py-0.5 font-extrabold">#{{ $category->sort_order }}</span>
        <span class="bg-parchment text-ink px-3 py-0.5">{{ $category->tag }}</span>
    </span>
</span>
