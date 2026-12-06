@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $activeTheme = $page['props']['theme'] ?? [];
    $primaryHex = $activeTheme['primaryColor'] ?? '#1B365D';
    $secondaryHex = $activeTheme['secondaryColor'] ?? '#395789';
    $goldHex = $activeTheme['goldColor'] ?? '#C4A462';
    $bgLightHex = $activeTheme['bgLight'] ?? '#EEF2F7';
    $bgDarkHex = $activeTheme['bgDark'] ?? '#0A1320';
    $faviconPath = $activeTheme['favicon'] ?? '/images/brand/asbu-emblem.png';
    $pwaIconPath = $activeTheme['pwaIcon'] ?? '/icons/apple-touch-icon.png';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="{{ $primaryHex }}">
        <meta name="description" content="ASBU Digital Platform — المركز العربي لتبادل الأخبار والبرامج التابع لاتحاد إذاعات الدول العربية">

        <title inertia>{{ config('app.name', 'ASBU Digital Platform') }}</title>

        <link rel="icon" type="image/png" href="{{ $faviconPath }}">
        <link rel="apple-touch-icon" href="{{ $pwaIconPath }}">
        <link rel="manifest" href="/manifest.webmanifest">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <style>
            :root {
                --color-asbu-primary: {{ $primaryHex }};
                --color-asbu-secondary: {{ $secondaryHex }};
                --color-asbu-gold: {{ $goldHex }};
                --color-asbu-bg: {{ $bgLightHex }};
                --color-asbu-dark: {{ $bgDarkHex }};
            }
        </style>

        <script>
            (function () {
                try {
                    const stored = localStorage.getItem('asbu-theme') || 'system';
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const useDark = stored === 'dark' || (stored === 'system' && prefersDark);
                    document.documentElement.classList.toggle('dark', useDark);
                } catch (e) {}
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @if (!empty($page['props']['schemaJsonLd']))
            <script type="application/ld+json">{!! $page['props']['schemaJsonLd'] !!}</script>
        @endif
        @inertiaHead
    </head>
    <body class="bg-asbu-bg text-slate-900 antialiased transition-colors duration-200 dark:bg-asbu-dark dark:text-slate-100">
        @inertia
    </body>
</html>
