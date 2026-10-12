<?php

/**
 * Central theme configuration.
 *
 * Every value here is a *default* — each Blade component accepts a prop
 * that overrides it. Values are intentionally expressed as semantic keys
 * (e.g. 'indigo', 'lg', 'default') rather than raw Tailwind strings so the
 * class strings stay inside the components and never get purged.
 */
return [

    // ------------------------------------------------------------------
    // Brand
    // ------------------------------------------------------------------
    'brand' => [
        'name'    => env('APP_NAME', 'Laravel'),
        'tagline' => 'Build something beautiful.',
    ],

    // ------------------------------------------------------------------
    // Logo — set `src` to override the built-in SVG mark
    // ------------------------------------------------------------------
    'logo' => [
        'src'      => null,
        'alt'      => env('APP_NAME', 'Laravel'),
        'height'   => 'h-9',
        'wordmark' => env('APP_NAME', 'Laravel'),
    ],

    // ------------------------------------------------------------------
    // Colour keys
    // ------------------------------------------------------------------
    'colors' => [
        'primary'   => 'indigo',
        'secondary' => 'slate',
        'accent'    => 'sky',
        'danger'    => 'red',
        'success'   => 'emerald',
        'warning'   => 'amber',
    ],

    // ------------------------------------------------------------------
    // Background variants
    // ------------------------------------------------------------------
    'background' => [
        'body'    => 'bg-slate-50 dark:bg-slate-950',
        'hero'    => 'bg-gradient-to-br from-indigo-600 via-violet-700 to-fuchsia-700',
        'navbar'  => 'bg-white/80 dark:bg-slate-900/80 backdrop-blur',
        'sidebar' => 'bg-white dark:bg-slate-900',
        'footer'  => 'bg-white dark:bg-slate-900',
        'section' => 'bg-white dark:bg-slate-900',
    ],

    // ------------------------------------------------------------------
    // Text colours
    // ------------------------------------------------------------------
    'text' => [
        'body'    => 'text-slate-900 dark:text-slate-100',
        'muted'   => 'text-slate-600 dark:text-slate-400',
        'on_hero' => 'text-white',
    ],

    'radius' => 'rounded-xl',
    'shadow' => 'shadow-sm',

    // ------------------------------------------------------------------
    // Navigation bar links
    // ------------------------------------------------------------------
    'navigation' => [
        ['label' => 'Features', 'href' => '#features'],
        ['label' => 'Pricing',  'href' => '#pricing'],
        ['label' => 'Docs',     'href' => '#docs'],
        ['label' => 'Contact',  'href' => '#contact'],
    ],

    // ------------------------------------------------------------------
    // Sidebar
    // ------------------------------------------------------------------
    'sidebar' => [
        'position'    => 'left',
        'width'       => 'w-72',
        'collapsible' => true,
        'links'       => [
            ['label' => 'Overview',  'href' => '#', 'icon' => 'home'],
            ['label' => 'Analytics', 'href' => '#', 'icon' => 'chart'],
            ['label' => 'Customers', 'href' => '#', 'icon' => 'users'],
            ['label' => 'Settings',  'href' => '#', 'icon' => 'cog'],
        ],
    ],

    // ------------------------------------------------------------------
    // Hero
    // ------------------------------------------------------------------
    'hero' => [
        'eyebrow'  => 'TALL Stack',
        'title'    => 'A welcome page you can reshape without touching a component.',
        'subtitle' => 'Props, slots and a central theme config drive every pixel — from the navbar to the footer.',
        'align'    => 'center',
        'size'     => 'lg',
    ],

    // ------------------------------------------------------------------
    // Feature cards
    // ------------------------------------------------------------------
    'cards' => [
        [
            'title'    => 'Blade Components',
            'subtitle' => 'Composable UI',
            'body'     => 'Every element is a Blade component with sensible defaults and full prop control.',
            'icon'     => 'sparkles',
            'variant'  => 'default',
        ],
        [
            'title'    => 'Alpine Interactivity',
            'subtitle' => 'Lightweight state',
            'body'     => 'Sidebar, modal, dropdowns and the dark-mode switch are plain Alpine — zero server round-trips.',
            'icon'     => 'bolt',
            'variant'  => 'default',
        ],
        [
            'title'    => 'Accessible & Responsive',
            'subtitle' => 'Mobile first',
            'body'     => 'Semantic markup, ARIA attributes, focus rings and keyboard traps baked in.',
            'icon'     => 'shield',
            'variant'  => 'default',
        ],
        [
            'title'    => 'Dark Mode Ready',
            'subtitle' => 'Class strategy',
            'body'     => 'Toggled through the Alpine UI store and persisted to localStorage.',
            'icon'     => 'moon',
            'variant'  => 'default',
        ],
        [
            'title'    => 'Theme Config',
            'subtitle' => 'config/theme.php',
            'body'     => 'One file to change brand colours, navigation, sidebar links and footer columns.',
            'icon'     => 'cog',
            'variant'  => 'default',
        ],
        [
            'title'    => 'Livewire Where It Matters',
            'subtitle' => 'Server state',
            'body'     => 'Used only for genuinely dynamic data — like the newsletter form below.',
            'icon'     => 'chart',
            'variant'  => 'default',
        ],
    ],

    // ------------------------------------------------------------------
    // Footer
    // ------------------------------------------------------------------
    'footer' => [
        'copyright' => 'Laravel. All rights reserved.',
        'columns'   => [
            [
                'title' => 'Product',
                'links' => [
                    ['label' => 'Features',  'href' => '#features'],
                    ['label' => 'Pricing',   'href' => '#pricing'],
                    ['label' => 'Changelog', 'href' => '#'],
                ],
            ],
            [
                'title' => 'Resources',
                'links' => [
                    ['label' => 'Documentation', 'href' => '#docs'],
                    ['label' => 'Guides',        'href' => '#'],
                    ['label' => 'API Reference', 'href' => '#'],
                ],
            ],
            [
                'title' => 'Company',
                'links' => [
                    ['label' => 'About',   'href' => '#'],
                    ['label' => 'Blog',    'href' => '#'],
                    ['label' => 'Contact', 'href' => '#contact'],
                ],
            ],
        ],
    ],
];