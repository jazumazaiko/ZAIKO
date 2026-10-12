{{--
|--------------------------------------------------------------------------
| welcome.hero
|--------------------------------------------------------------------------
| Full-bleed hero band.
|
| Props
|   eyebrow    : string|null
|   title      : string|null
|   subtitle   : string|null
|   background : Tailwind classes (solid, gradient or an image url + overlay)
|   textColor  : Tailwind text colour classes
|   align      : left|center
|   size       : sm|md|lg|xl   — vertical rhythm
|   overlay    : Tailwind classes for an optional scrim (useful with bg images)
|
| Slots
|   logo       : mark rendered above the eyebrow
|   actions    : CTA row
|   default    : anything below the CTAs (trust badges, screenshot…)
|--------------------------------------------------------------------------
--}}
@props([
    'eyebrow'    => config('theme.hero.eyebrow'),
    'title'      => config('theme.hero.title'),
    'subtitle'   => config('theme.hero.subtitle'),
    'background' => config('theme.background.hero'),
    'textColor'  => config('theme.text.on_hero'),
    'align'      => config('theme.hero.align', 'center'),
    'size'       => config('theme.hero.size', 'lg'),
    'overlay'    => null,
])

@php
    $paddings = [
        'sm' => 'py-14 sm:py-16',
        'md' => 'py-20 sm:py-24',
        'lg' => 'py-24 sm:py-32',
        'xl' => 'py-32 sm:py-40',
    ];

    $alignment = $align === 'left'
        ? 'items-start text-left'
        : 'items-center text-center';

    $maxWidth = $align === 'left' ? 'max-w-2xl' : 'max-w-3xl mx-auto';
@endphp

<section {{ $attributes->merge(['class' => "relative overflow-hidden {$background} {$textColor}"]) }}>
    @if ($overlay)
        <div class="absolute inset-0 {{ $overlay }}" aria-hidden="true"></div>
    @endif

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 {{ $paddings[$size] ?? $paddings['lg'] }}">
        <div class="flex flex-col gap-6 {{ $alignment }}">

            @isset($logo)
                <div>{{ $logo }}</div>
            @endisset

            @if ($eyebrow)
                <p class="text-xs font-semibold uppercase tracking-[0.2em] opacity-80">
                    {{ $eyebrow }}
                </p>
            @endif

            @if ($title)
                <h1 class="{{ $maxWidth }} text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                    {{ $title }}
                </h1>
            @endif

            @if ($subtitle)
                <p class="{{ $maxWidth }} text-lg leading-8 opacity-90 sm:text-xl">
                    {{ $subtitle }}
                </p>
            @endif

            @isset($actions)
                <div class="mt-2 flex flex-wrap items-center justify-center gap-3">
                    {{ $actions }}
                </div>
            @endisset

            {{ $slot ?? '' }}
        </div>
    </div>
</section>