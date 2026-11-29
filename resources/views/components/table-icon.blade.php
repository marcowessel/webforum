@props(['icon' => \App\Enums\CategoryIcon::Coffee, 'size' => 'w-9 h-9'])

@php
    $resolvedIcon = $icon instanceof \App\Enums\CategoryIcon
        ? $icon
        : (\App\Enums\CategoryIcon::tryFrom((string) $icon) ?? \App\Enums\CategoryIcon::Coffee);
@endphp

<svg {{ $attributes->merge(['class' => $size, 'viewBox' => '0 0 48 48', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2.5', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true']) }}>
    @switch($resolvedIcon->value)
        @case('chest')
            <path d="M8 21h32v16a3 3 0 01-3 3H11a3 3 0 01-3-3V21z" fill="currentColor" fill-opacity="0.18" />
            <path d="M6 21l4-9h28l4 9H6z" fill="currentColor" fill-opacity="0.1" />
            <path d="M24 27.5s-4.5-3-4.5-5.7c0-1.5 1.2-2.6 2.6-2.6.9 0 1.5.5 1.9 1.1.4-.6 1-1.1 1.9-1.1 1.4 0 2.6 1.1 2.6 2.6 0 2.7-4.5 5.7-4.5 5.7z" fill="currentColor" fill-opacity="0.3" />
            <path d="M20 21v3h8v-3" />
            @break
        @case('garden')
            <path d="M6 22c5-1 10-7 16-12 6 5 11 11 16 12" />
            <path d="M10 21v17h24V21" fill="currentColor" fill-opacity="0.14" />
            <path d="M18 38v-9h8v9" fill="currentColor" fill-opacity="0.22" />
            <path d="M38 38V26m0 4c3-2 5-1 5 2s-2 4-5 3m0-3c-3-2-5-1-5 2s2 4 5 3" fill="currentColor" fill-opacity="0.2" />
            <path d="M6 38h37" />
            @break
        @case('pot')
            <path d="M17 14c0-2.5 2-3.5 2-5.5M24 13c0-2.5 2-3.5 2-5.5M31 14c0-2.5 2-3.5 2-5.5" />
            <path d="M10 21h28v11a8 8 0 01-8 8H18a8 8 0 01-8-8V21z" fill="currentColor" fill-opacity="0.18" />
            <path d="M7 21h34M10 25H6.5M38 25h3.5" />
            <path d="M31 21l5-8" />
            @break
        @case('lamp')
            <path d="M15 22l3-11h12l3 11H15z" fill="currentColor" fill-opacity="0.22" />
            <path d="M24 22v16M16 38h16" />
            <path d="M10 14l-2-1M38 14l2-1M24 7V5M13 28c2 4 6 6 11 6s9-2 11-6" />
            @break
        @case('book')
            <path d="M24 14c-4-3-10-4-15-2v23c5-2 11-1 15 2 4-3 10-4 15-2V12c-5-2-11-1-15 2z" fill="currentColor" fill-opacity="0.16" />
            <path d="M24 14v23" />
            <path d="M13 19h6M13 24h6M29 19h6M29 24h5" />
            <path d="M31 12v8l2-1.5L35 20v-8" fill="currentColor" fill-opacity="0.3" />
            @break
        @case('radio')
            <rect x="7" y="18" width="34" height="21" rx="4" fill="currentColor" fill-opacity="0.16" />
            <circle cx="17" cy="28.5" r="5" fill="currentColor" fill-opacity="0.22" />
            <path d="M27 25h9M27 30h9M27 34h6" />
            <path d="M16 14V7l9-2v7" />
            <circle cx="14" cy="14" r="2" fill="currentColor" />
            <circle cx="23" cy="12" r="2" fill="currentColor" />
            @break
        @case('paw')
            <ellipse cx="13" cy="18" rx="3" ry="4" fill="currentColor" fill-opacity="0.24" />
            <ellipse cx="20.5" cy="12.5" rx="3" ry="4.2" fill="currentColor" fill-opacity="0.24" />
            <ellipse cx="28.5" cy="12.5" rx="3" ry="4.2" fill="currentColor" fill-opacity="0.24" />
            <ellipse cx="35.5" cy="18" rx="3" ry="4" fill="currentColor" fill-opacity="0.24" />
            <path d="M24 21c-6 0-10 5.5-10 10.5 0 4 3.5 6.5 7 5.5 1.8-.5 4.2-.5 6 0 3.5 1 7-1.5 7-5.5C34 26.5 30 21 24 21z" fill="currentColor" fill-opacity="0.24" />
            @break
        @case('bench')
            <circle cx="17" cy="15" r="8" fill="currentColor" fill-opacity="0.2" />
            <path d="M17 23v16" />
            <path d="M21 27h18v5H21z" fill="currentColor" fill-opacity="0.18" />
            <path d="M20 35h20M23 32v7M37 32v7M7 39h35" />
            @break
        @case('teapot')
            <path d="M13 21h20v8a9 9 0 01-9 9h-2a9 9 0 01-9-9v-8z" fill="currentColor" fill-opacity="0.2" />
            <path d="M13 24c-4 0-6-3-6-5M33 22h3a3.5 3.5 0 010 7h-3" />
            <path d="M18 21c0-3 2.5-5 5-5s5 2 5 5" />
            <path d="M23 13c2-3 6-4 8-2-1 3-5 4-8 2z" fill="currentColor" fill-opacity="0.28" />
            @break
        @case('yarn')
            <circle cx="24" cy="26" r="11" fill="currentColor" fill-opacity="0.2" />
            <path d="M15 22c5 1 11 4 17 8M16 31c6-1 12-4 17-9M19 16c1 6 3 13 6 19" />
            <path d="M12 12l24 26M36 12L12 38" />
            <circle cx="11" cy="11" r="2" fill="currentColor" />
            <circle cx="37" cy="11" r="2" fill="currentColor" />
            @break
        @case('dialogue')
            <path d="M7 13a4 4 0 014-4h12a4 4 0 014 4v7a4 4 0 01-4 4h-7l-5 4v-4h0a4 4 0 01-4-4v-7z" fill="currentColor" fill-opacity="0.18" />
            <path d="M21 20h16a4 4 0 014 4v5a4 4 0 01-4 4h-2v4l-5-4h-9" fill="currentColor" fill-opacity="0.12" />
            <path d="M9 39h30M15 39v4M33 39v4" />
            @break
        @default
            <path d="M24 16s-5-3.4-5-6.6c0-1.8 1.4-3 3-3 1 0 1.7.5 2 1.2.3-.7 1-1.2 2-1.2 1.6 0 3 1.2 3 3C29 12.6 24 16 24 16z" fill="currentColor" fill-opacity="0.22" />
            <path d="M9 21h12v7.5a6 6 0 01-12 0V21z" fill="currentColor" fill-opacity="0.18" />
            <path d="M9 23.5H7a2.5 2.5 0 000 5h2" />
            <path d="M27 21h12v7.5a6 6 0 01-12 0V21z" fill="currentColor" fill-opacity="0.18" />
            <path d="M39 23.5h2a2.5 2.5 0 010 5h-2" />
            <path d="M7 39h34" />
    @endswitch
</svg>
