{{--
|--------------------------------------------------------------------------
| welcome.button
|--------------------------------------------------------------------------
| A polymorphic (button / anchor) button with semantic variants.
|
| Props
|   variant      : primary|secondary|danger|success|warning|ghost|outline|link
|   size         : xs|sm|md|lg|xl
|   type         : HTML button type when not rendering an <a>  (default: button)
|   href         : string|null  — renders an <a> instead of a <button>
|   icon         : string|null  — leading icon key (see welcome.icon)
|   iconTrailing : string|null  — trailing icon key
|   loading      : bool         — swaps the leading icon for a spinner
|   block        : bool         — full width
|   pill         : bool         — fully rounded
|
| Slots
|   default      : button label
|
| Notes
|   Extra Tailwind classes passed via `class` are merged, so you can always
|   override the palette ad-hoc:  class="bg-pink-600 hover:bg-pink-500"
|--------------------------------------------------------------------------
--}}
@props([
    'variant'      => 'primary',
    'size'         => 'md',
    'type'         => 'button',
    'href'         => null,
    'icon'         => null,
    'iconTrailing' => null,
    'loading'      => false,
    'block'        => false,
    'pill'         => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold '
          . 'transition ease-in-out duration-150 focus:outline-none '
          . 'focus-visible:ring-2 focus-visible:ring-offset-2 '
          . 'dark:focus-visible:ring-offset-slate-900 '
          . 'disabled:opacity-50 disabled:pointer-events-none';

    $sizes = [
        'xs' => 'px-2.5 py-1.5 text-xs rounded-md',
        'sm' => 'px-3 py-2 text-xs rounded-md',
        'md' => 'px-4 py-2.5 text-sm rounded-lg',
        'lg' => 'px-5 py-3 text-base rounded-lg',
        'xl' => 'px-6 py-3.5 text-base rounded-xl',
    ];

    $variants = [
        'primary'   => 'bg-indigo-600 text-white hover:bg-indigo-500 active:bg-indigo-700 '
                     . 'focus-visible:ring-indigo-500 shadow-sm',
        'secondary' => 'bg-white text-slate-700 border border-slate-300 shadow-sm '
                     . 'hover:bg-slate-50 active:bg-slate-100 focus-visible:ring-slate-400 '
                     . 'dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600 '
                     . 'dark:hover:bg-slate-700',
        'danger'    => 'bg-red-600 text-white hover:bg-red-500 active:bg-red-700 '
                     . 'focus-visible:ring-red-500 shadow-sm',
        'success'   => 'bg-emerald-600 text-white hover:bg-emerald-500 active:bg-emerald-700 '
                     . 'focus-visible:ring-emerald-500 shadow-sm',
        'warning'   => 'bg-amber-500 text-white hover:bg-amber-400 active:bg-amber-600 '
                     . 'focus-visible:ring-amber-500 shadow-sm',
        'ghost'     => 'bg-transparent text-slate-700 hover:bg-slate-100 active:bg-slate-200 '
                     . 'focus-visible:ring-slate-400 dark:text-slate-300 '
                     . 'dark:hover:bg-slate-800 dark:active:bg-slate-700',
        'outline'   => 'bg-transparent text-indigo-600 border border-indigo-600 '
                     . 'hover:bg-indigo-50 focus-visible:ring-indigo-500 '
                     . 'dark:text-indigo-400 dark:border-indigo-500 dark:hover:bg-indigo-500/10',
        'link'      => 'bg-transparent text-indigo-600 underline-offset-4 hover:underline '
                     . 'focus-visible:ring-indigo-500 dark:text-indigo-400 px-0 py-0',
    ];

    $classes = trim(implode(' ', array_filter([
        $base,
        $sizes[$size] ?? $sizes['md'],
        $variants[$variant] ?? $variants['primary'],
        $block ? 'w-full' : null,
        $pill ? 'rounded-full' : null,
    ])));

    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if ($href)
        href="{{ $href }}"
    @else
        type="{{ $type }}"
    @endif
    @if ($loading)
        disabled aria-busy="true"
    @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    @if ($loading)
        <svg class="h-4 w-4 shrink-0 animate-spin" xmlns="http://www.w3.org/2000/svg"
             fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
        </svg>
        <span class="sr-only">Loading</span>
    @elseif ($icon)
        <x-welcome.icon :name="$icon" size="sm" />
    @endif

    {{ $slot }}

    @if ($iconTrailing && ! $loading)
        <x-welcome.icon :name="$iconTrailing" size="sm" />
    @endif
</{{ $tag }}>