<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
    class="scroll-smooth h-full {{ ($_COOKIE['theme'] ?? null) === 'dark' ? 'dark' : '' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset("brand/sync-icon.svg") }}" type="image/x-icon">
    <title>{{ $title ?? __('app.title') }}</title>

    {{--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/dark.min.css"> --}}
    {{--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>

<body class="h-full bg-white transition-colors duration-300 dark:bg-black antialiased">

    <x-navbar />
    <x-blured-circle />
    <x-scroll-to-top />
    <x-whatsapp />

    <main>
        {{ $slot }}
    </main>

    <x-footer />


    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @livewireScripts

    <script>
        // This is the "key turn" for Livewire navigation
        document.addEventListener('livewire:navigated', () => {
            console.log('Page swapped! Restarting animations...');
            // Call your typewriter function here
        });

        function highlightAllCode() {
            document.querySelectorAll('pre code').forEach((el) => {
                // Check if already highlighted to avoid double-processing
                if (!el.classList.contains('hljs')) {
                    hljs.highlightElement(el);
                }
            });
        }

        // Run on initial load
        document.addEventListener('DOMContentLoaded', highlightAllCode);

        // Run after Livewire navigation (Crucial for wire:navigate)
        document.addEventListener('livewire:navigated', highlightAllCode);

        // Keep this if you also use Inertia in parts of the app
        document.addEventListener('inertia:finish', highlightAllCode);
    </script>
</body>

</html>