@props([
    'bag' => 'default',
    'title' => 'Bitte schau kurz noch einmal über deine Eingaben:',
])

@php
    $errorBag = $errors->getBag($bag);
@endphp

@if ($errorBag->any())
    <div {{ $attributes->merge([
        'role' => 'alert',
        'aria-live' => 'assertive',
        'class' => 'bg-terracottalight border-3 border-terracotta text-terracottadark rounded-2xl p-4 sm:p-5 font-bold flex flex-col gap-2 shadow-sm',
    ]) }}>
        <div class="flex items-center gap-2">
            <span class="text-2xl shrink-0" aria-hidden="true">⚠️</span>
            <span>{{ $title }}</span>
        </div>
        <ul class="list-disc list-inside text-base font-normal space-y-1">
            @foreach ($errorBag->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
