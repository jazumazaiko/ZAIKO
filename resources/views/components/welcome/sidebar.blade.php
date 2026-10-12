{{--
|--------------------------------------------------------------------------
| welcome.sidebar
|--------------------------------------------------------------------------
| Off-canvas navigation controlled by the Alpine UI store. Toggle it from
| anywhere with  @click="$store.welcome.toggleSidebar()".
|
| Props
|   id           : string        — matches aria-controls on the navbar toggle
|   position     : left|right
|   width        : Tailwind width utility
|   links        : array<{label,href,icon?}>
|   title        : string|null   — panel heading
|   background   : Tailwind classes
|   overlayClass : Tailwind classes for the backdrop
|   closeOnNav   : bool          — auto-close when a link is clicked
|
| Slots
|   default      : custom nav markup rendered above `links`
|   footer       : pinned panel footer (user card, CTA…)
|--------------------------------------------------------------------------
--}}
@props([
    'id'           => 'app-sidebar',
    'position'     => config('theme.sidebar.position', 'left'),
    'width'        => config('theme.sidebar.width', 'w-72'),
    'links'        => config('theme.sidebar.links', []),
    'title'        => null,
    'background'   => config('theme.background.sidebar'),
    'overlayClass' => 'bg-slate-900/60 backdrop-blur-sm',
    'closeOnNav'   => true,
])

@php
    $side      = $position === 'right' ? 'right-0' : 'left-0';
    $enterFrom = $position === 'right' ? 'translate-x-full' : '-translate-x-full';
@endphp

<div
    x-data
    x-cloak
    x-show="$store.welcome.sidebarOpen"
    class="fixed inset-0 z-50 overflow-hidden"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $title ?? __('Sidebar') }}"
    @keydown.escape.window="$store.welcome.closeSidebar()"
>
    {{-- Backdrop ------------------------------------------------------------ --}}
    <div
        x-show="$store.welcome.sidebarOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 {{ $overlayClass }}"
        @click="$store.welcome.closeSidebar()"
        aria-hidden="true"
    ></div>

    {{-- Panel --------------------------------------------------------------- --}}
    <aside
        id="{{ $id }}"
        x-show="$store.welcome.sidebarOpen"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="{{ $enterFrom }}"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="{{ $enterFrom }}"
        class="absolute inset-y-0 {{ $side }} flex {{ $width }} max-w-[85vw] flex-col
               {{ $background }} shadow-2xl"
    >
        {{-- Header --}}
        <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b
                    border-slate-200 px-4 dark:border-slate-800">
            <span class="truncate text-sm font-semibold uppercase tracking-wider
                         text-slate-500 dark:text-slate-400">
                {{ $title ?? config('theme.brand.name') }}
            </span>

            <button
                type="button"
                @click="$store.welcome.closeSidebar()"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500
                       hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2
                       focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-slate-800
                       dark:hover:text-slate-100"
            >
                <x-welcome.icon name="x" />
                <span class="sr-only">{{ __('Close sidebar') }}</span>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="{{ __('Sidebar navigation') }}">
            {{ $slot ?? '' }}

            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] ?? '#' }}"
                    @if ($closeOnNav) @click="$store.welcome.closeSidebar()" @endif
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                           text-slate-700 transition hover:bg-slate-100 hover:text-slate-900
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
                           dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white"
                >
                    @isset($link['icon'])
                        <x-welcome.icon :name="$link['icon']" size="sm" class="text-slate-400" />
                    @endisset
                    <span class="truncate">{{ $link['label'] ?? '' }}</span>
                </a>
            @endforeach
        </nav>

        {{-- Footer --}}
        @isset($footer)
            <div class="shrink-0 border-t border-slate-200 p-4 dark:border-slate-800">
                {{ $footer }}
            </div>
        @endisset
    </aside>
</div>