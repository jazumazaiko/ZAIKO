{{--
|--------------------------------------------------------------------------
| welcome.theme-toggle
|--------------------------------------------------------------------------
| Light / dark switch wired to the Alpine UI store and persisted to
| localStorage. The initial class is applied by an inline script in
| <x-welcome-layout> to avoid a flash of the wrong theme.
|
| Props
|   size : sm|md|lg  — button hit-area size
|--------------------------------------------------------------------------
--}}
@props(['size' => 'md'])

@php
    $sizes = [
        'sm' => 'h-8 w-8',
        'md' => 'h-10 w-10',
        'lg' => 'h-11 w-11',
    ];
@endphp

<button
    type="button"
    x-data
    @click="$store.welcome.toggleTheme()"
    :aria-label="$store.welcome.theme === 'dark'
        ? '{{ __('Switch to light mode') }}'
        : '{{ __('Switch to dark mode') }}'"
    :aria-pressed="($store.welcome.theme === 'dark').toString()"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center rounded-lg text-slate-500 transition
                    hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2
                    focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-slate-800
                    dark:hover:text-slate-100 ' . ($sizes[$size] ?? $sizes['md']),
    ]) }}
>
    <x-welcome.icon name="sun" x-show="$store.welcome.theme === 'dark'" x-cloak />
    <x-welcome.icon name="moon" x-show="$store.welcome.theme !== 'dark'" x-cloak />
</button>