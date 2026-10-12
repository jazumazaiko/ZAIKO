{{--
|--------------------------------------------------------------------------
| welcome.modal
|--------------------------------------------------------------------------
| Accessible dialog with focus trapping, ESC-to-close and backdrop control.
| The original Breeze <x-modal> is untouched so auth/profile pages keep
| working; this component simply adds slots and styling props.
|
| Open it from anywhere with:
|     <button x-data @click="$dispatch('open-modal', 'my-modal')">Open</button>
| Close with:  $dispatch('close-modal', 'my-modal')  or  $dispatch('close')
|
| Props
|   name       : string        — unique identifier
|   show       : bool          — open on first render (e.g. validation errors)
|   maxWidth   : sm|md|lg|xl|2xl|3xl|4xl|5xl|full
|   closeable  : bool          — allow ESC / backdrop dismissal
|   backdrop   : Tailwind classes for the overlay
|   panel      : Tailwind classes for the dialog surface
|   padding    : Tailwind padding for the content area
|   focusable  : bool          — focus the first focusable element on open
|
| Slots
|   title      : dialog heading
|   default    : dialog body
|   footer     : action row (rendered inside a bordered footer)
|--------------------------------------------------------------------------
--}}
@props([
    'name'      => 'modal',
    'show'      => false,
    'maxWidth'  => '2xl',
    'closeable' => true,
    'backdrop'  => 'bg-slate-900/60 backdrop-blur-sm',
    'panel'     => 'bg-white dark:bg-slate-900',
    'padding'   => 'p-6',
    'focusable' => false,
])

@php
    $maxWidthClass = [
        'sm'   => 'sm:max-w-sm',
        'md'   => 'sm:max-w-md',
        'lg'   => 'sm:max-w-lg',
        'xl'   => 'sm:max-w-xl',
        '2xl'  => 'sm:max-w-2xl',
        '3xl'  => 'sm:max-w-3xl',
        '4xl'  => 'sm:max-w-4xl',
        '5xl'  => 'sm:max-w-5xl',
        'full' => 'sm:max-w-full',
    ][$maxWidth] ?? 'sm:max-w-2xl';
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            const selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])';
            return [...$el.querySelectorAll(selector)].filter(el => ! el.hasAttribute('disabled'));
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable()  { return this.focusables().slice(-1)[0] },
        nextFocusable()  { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable()  { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('overflow-y-hidden');
            {{ $focusable ? 'setTimeout(() => firstFocusable()?.focus(), 100);' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
        }
    })"
    x-on:open-modal.window="$event.detail === '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail === '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    @if ($closeable)
        x-on:keydown.escape.window="show = false"
    @endif
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable()?.focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable()?.focus()"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
    style="display: {{ $show ? 'block' : 'none' }};"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $name }}-title"
>
    {{-- Backdrop ------------------------------------------------------------ --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 transform transition-all"
        @if ($closeable) @click="show = false" @endif
        aria-hidden="true"
    >
        <div class="absolute inset-0 {{ $backdrop }}"></div>
    </div>

    {{-- Panel --------------------------------------------------------------- --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative mb-6 w-full overflow-hidden rounded-xl shadow-xl transition-all
               sm:mx-auto {{ $maxWidthClass }} {{ $panel }}"
    >
        @isset($title)
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-6 py-4
                        dark:border-slate-800">
                <h2 id="{{ $name }}-title" class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                    {{ $title }}
                </h2>

                @if ($closeable)
                    <button type="button" @click="show = false"
                            class="-me-2 inline-flex h-8 w-8 items-center justify-center rounded-lg
                                   text-slate-400 hover:bg-slate-100 hover:text-slate-700
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
                                   dark:hover:bg-slate-800 dark:hover:text-slate-200">
                        <x-welcome.icon name="x" size="sm" />
                        <span class="sr-only">{{ __('Close') }}</span>
                    </button>
                @endif
            </div>
        @endisset

        <div class="{{ $padding }}">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200
                        bg-slate-50 px-6 py-4 dark:border-slate-800 dark:bg-slate-900/50">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>