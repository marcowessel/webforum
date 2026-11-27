@props(['title' => 'Das PlauderStübchen – Gemütlich plaudern von Tisch zu Tisch', 'activeCategory' => null, 'minimal' => false])

<!DOCTYPE html>
<html lang="de" class="font-scale-normal">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-home-url="{{ route('home') }}" class="min-h-screen flex flex-col selection:bg-amberlight selection:text-ink">
    <a href="#hauptinhalt" data-smooth-scroll class="skip-link">
        Direkt zum Inhalt springen
    </a>

    <x-layout.scroll-top />
    <x-layout.toast />
    <x-layout.header :minimal="$minimal" />

    <!-- HAUPTINHALT -->
    <main id="hauptinhalt" tabindex="-1" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex flex-col gap-6">
        {{ $slot }}
    </main>

    <x-layout.footer />

    <x-modals.font-scale />

    @unless ($minimal)
        @guest
            <x-modals.auth />
        @endguest
    @endunless

    <x-modals.help />

    @unless ($minimal)
        @auth
            <x-modals.new-topic :active-category="$activeCategory" :nav-categories="$navCategories" />
        @endauth
    @endunless
</body>
</html>
