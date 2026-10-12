{{--
|--------------------------------------------------------------------------
| welcome.navbar
|--------------------------------------------------------------------------
| Responsive top navigation with a hamburger that toggles the global
| sidebar, plus an inline mobile menu.
|
| Props
|   brand      : string              — wordmark text
|   brandHref  : string              — logo link target
|   links      : array<{label,href}> — desktop + mobile nav links
|   sticky     : bool
|   background : Tailwind classes    — defaults to config('theme.background.navbar')
|   showToggle : bool                — show the sidebar hamburger
|
| Slots
|   logo       : brand mark (falls back to <x-application-logo>)
|   actions    : right-hand controls (theme toggle, auth buttons…)
|   mobile     : extra content appended to the mobile panel
|--------------------------------------------------------------------------
--}}
@props([
    'brand'      => config('theme.brand.name'),
    'brandHref'  => '/',
    'links'      => config('theme.navigation', []),
    'sticky'     => true,
    'background' => config('theme.background.navbar'),
    'showToggle' => true,
])

<header
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    @class([
        'z-40 w-full border-b border-slate-200/70 dark:border-slate-800',
        $background,
        'sticky top-0' => $sticky,
    ])
>
    <nav class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8"
         aria-label="{{ __('Main navigation') }}">

        {{-- Sidebar toggle -------------------------------------------------- --}}
        @if ($showToggle)
            <button
                type="button"
                @click="$store.welcome.toggleSidebar()"
                class="-ms-2 inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500
                       hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2
                       focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-slate-800
                       dark:hover:text-slate-100"
                :aria-expanded="$store.welcome.sidebarOpen.toString()"
                aria-controls="app-sidebar"
            >
                <x-welcome.icon name="menu" />
                <span class="sr-only">{{ __('Toggle sidebar') }}</span>
            </button>
        @endif

        {{-- Brand ----------------------------------------------------------- --}}
        <a href="{{ $brandHref }}"
           class="flex items-center gap-2 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
            @isset($logo)
                {{ $logo }}
            @else
                <x-application-logo class="h-8 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
            @endisset
            <span class="text-base font-semibold tracking-tight">{{ $brand }}</span>
        </a>

        {{-- Desktop links --------------------------------------------------- --}}
        @if (! empty($links))
            <ul class="ms-6 hidden items-center gap-1 lg:flex">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] ?? '#' }}"
                           @class([
                               'rounded-lg px-3 py-2 text-sm font-medium transition',
                               'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white',
                           ])>
                            {{ $link['label'] ?? '' }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Right side ------------------------------------------------------ --}}
        <div class="ms-auto flex items-center gap-2">
            {{ $actions ?? '' }}

            @if (! empty($links))
                <button
                    type="button"
                    @click="mobileOpen = ! mobileOpen"
                    class="-me-2 inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500
                           hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2
                           focus-visible:ring-indigo-500 lg:hidden dark:text-slate-400
                           dark:hover:bg-slate-800 dark:hover:text-slate-100"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-menu"
                >
                    <x-welcome.icon name="menu" x-show="! mobileOpen" />
                    <x-welcome.icon name="x" x-show="mobileOpen" x-cloak />
                    <span class="sr-only">{{ __('Toggle navigation') }}</span>
                </button>
            @endif
        </div>
    </nav>

    {{-- Mobile panel -------------------------------------------------------- --}}
    @if (! empty($links) || isset($mobile))
        <div
            id="mobile-menu"
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="border-t border-slate-200 bg-white px-4 pb-4 pt-2 lg:hidden dark:border-slate-800 dark:bg-slate-900"
        >
            <ul class="space-y-1">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] ?? '#' }}"
                           @click="mobileOpen = false"
                           class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700
                                  hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                            {{ $link['label'] ?? '' }}
                        </a>
                    </li>
                @endforeach
            </ul>

            @isset($mobile)
                <div class="mt-3 border-t border-slate-200 pt-3 dark:border-slate-800">
                    {{ $mobile }}
                </div>
            @endisset
        </div>
    @endif
</header>