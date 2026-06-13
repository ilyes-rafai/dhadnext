<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
    class="scroll-smooth h-full {{ ($_COOKIE['theme'] ?? null) === 'dark' ? 'dark' : '' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="DHAD Next | Full-Stack Architecture & Offensive Security">
    <meta name="description"
        content="Master modern engineering and the hacker mindset. Deep dives into Full-Stack Architecture, Laravel, web development, and Offensive Security. Escape tutorial hell.">
    <meta name="keywords"
        content="Full-Stack Architecture, Offensive Security, Cyber Security, Laravel, TailwindCSS, Web Development Tutorials, Ethical Hacking, TryHackMe, Penetration Testing, DHAD Hackers, Ilyes Rafai">
    <meta name="author" content="Ilyes Rafai & DHAD Solutions">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="language" content="English">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/">
    <meta property="og:site_name" content="DHAD Next">
    <meta property="og:title" content="DHAD Next | Full-Stack Architecture & Offensive Security">
    <meta property="og:description"
        content="Where modern engineering meets the hacker mindset. Project-driven training to build resilient systems and escape tutorial hell.">
    <meta property="og:image" content="{{ asset('img/og-image-dhad.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="DHAD Next - Build with Logic. Break with Intent.">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://yourdomain.com/">
    <meta name="twitter:title" content="DHAD Next | Full-Stack Architecture & Offensive Security">
    <meta name="twitter:description"
        content="Bridge the gap between pure engineering and offensive intelligence. Start building reality today.">
    <meta name="twitter:image" content="https://yourdomain.com/img/seo/twitter-card-dhad.jpg">
    <meta name="twitter:site" content="@dhadhackers">
    <meta name="twitter:creator" content="@ilyesrafai">


    <link rel="canonical" href="https://yourdomain.com/">

    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#FF0000">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#FF0000">

    <link rel="shortcut icon" href="{{ asset("brand/sync-icon.svg") }}" type="image/x-icon">
    <title>{{ $title ?? __('app.title') }}</title>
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
            // console.log('Page swapped! Restarting animations...');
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