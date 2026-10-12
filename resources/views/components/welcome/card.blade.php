{{--
|--------------------------------------------------------------------------
| welcome.card
|--------------------------------------------------------------------------
| A surface with optional image, header, title, subtitle, body, footer and
| actions regions.
|
| Props
|   title     : string|null
|   subtitle  : string|null
|   image     : string|null   — URL for the top media area
|   imageAlt  : string
|   href      : string|null   — renders the whole card as a link
|   variant   : default|elevated|outline|glass|brand
|   padding   : Tailwind padding utility applied to the content area
|   hover     : bool          — lift + shadow on hover
|   divider   : bool          — hairline between body and footer
|
| Slots
|   image     : overrides the `image` prop with custom markup
|   header    : area above the title (badges, icons, avatars…)
|   title     : overrides the `title` prop
|   subtitle  : overrides the `subtitle` prop
|   default   : card body
|   actions   : right-aligned area inside the footer
|   footer    : full footer area
|--------------------------------------------------------------------------
--}}
@props([
    'title'    => null,
    'subtitle' => null,
    'image'    => null,
    'imageAlt' => '',
    'href'     => null,
    'variant'  => 'default',
    'padding'  => 'p-6',
    'hover'    => false,
    'divider'  => true,
])

@php
    $variants = [
        'default'  => 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm',
        'elevated' => 'bg-white dark:bg-slate-900 shadow-lg',
        'outline'  => 'bg-transparent border-2 border-slate-300 dark:border-slate-700',
        'glass'    => 'bg-white/10 backdrop-blur border border-white/20 text-white',
        'brand'    => 'bg-indigo-600 text-white border border-indigo-500 shadow-md',
    ];

    $classes = trim(implode(' ', array_filter([
        'group flex flex-col overflow-hidden rounded-xl',
        $variants[$variant] ?? $variants['default'],
        'transition duration-200 ease-out',
        $hover ? 'hover:-translate-y-1 hover:shadow-xl hover:border-indigo-300 dark:hover:border-indigo-700' : null,
    ])));

    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    {{-- Media ------------------------------------------------------------ --}}
    @isset($image)
        <div class="shrink-0">{{ $image }}</div>
    @elseif ($image)
        <img src="{{ $image }}" alt="{{ $imageAlt }}"
             class="h-48 w-full shrink-0 object-cover" loading="lazy">
    @endisset

    {{-- Header / title / subtitle ---------------------------------------- --}}
    @if (isset($header) || $title || isset($title) || $subtitle || isset($subtitle))
        <div class="{{ $padding }} pb-0">
            @isset($header)
                <div class="mb-4">{{ $header }}</div>
            @endisset

            @if (isset($title) || $title)
                <h3 class="text-lg font-semibold leading-6">
                    {{ $title ?? $title }}
                </h3>
            @endif

            @if (isset($subtitle) || $subtitle)
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    {{ $subtitle ?? $subtitle }}
                </p>
            @endif
        </div>
    @endif

    {{-- Body -------------------------------------------------------------- --}}
    <div class="{{ $padding }} flex-1 text-sm text-slate-600 dark:text-slate-300">
        {{ $slot }}
    </div>

    {{-- Footer ------------------------------------------------------------ --}}
    @if (isset($footer) || isset($actions))
        <div class="{{ $padding }} pt-0 mt-auto">
            <div class="{{ $divider ? 'border-t border-slate-200 pt-4 dark:border-slate-800' : '' }}
                        flex items-center justify-between gap-3">
                <div class="min-w-0">{{ $footer ?? '' }}</div>
                @isset($actions)
                    <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
                @endisset
            </div>
        </div>
    @endif
</{{ $tag }}>