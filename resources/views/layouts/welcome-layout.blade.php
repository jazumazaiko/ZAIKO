{{--
|--------------------------------------------------------------------------
| welcome-layout
|--------------------------------------------------------------------------
| Standalone document shell for marketing pages. Keeps auth/profile pages
| (which use layouts.guest / layouts.app) completely untouched.
|
| Props
|   title      : string    — <title> content
|   bodyClass  : string    — defaults to the theme body background + text colour
|   withVite   : bool
|
| Slots
|   head       : extra <head> markup (meta, og tags…)
|   default    : page content
|--------------------------------------------------------------------------
--}}
@props([
    'title'     => config('app.name', 'Laravel'),
    'bodyClass' => config('theme.background.body') . ' ' . config('theme.text.body'),
    'withVite'  => true,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    {{-- Avoid a flash of the wrong theme before Alpine boots. --}}
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('theme');
                var dark = stored === 'dark'
                    || (! stored && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @if ($withVite)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{ $head ?? '' }}
</head>
<body {{ $attributes->merge(['class' => 'min-h-full font-sans antialiased ' . $bodyClass]) }}>
    {{ $slot }}
</body>
</html>