{{--
|--------------------------------------------------------------------------
| welcome.footer
|--------------------------------------------------------------------------
| Props
|   brand      : string
|   tagline    : string|null
|   columns    : array<{title, links: array<{label,href}>}>
|   copyright  : string|null
|   background : Tailwind classes
|
| Slots
|   logo       : brand mark
|   legal      : extra links on the bottom bar
|--------------------------------------------------------------------------
--}}
@props([
    'brand'      => config('theme.brand.name'),
    'tagline'    => config('theme.brand.tagline'),
    'columns'    => config('theme.footer.columns', []),
    'copyright'  => config('theme.footer.copyright'),
    'background' => config('theme.background.footer'),
])

<footer {{ $attributes->merge(['class' => "border-t border-slate-200 dark:border-slate-800 {$background}"]) }}>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-4">

            {{-- Brand ------------------------------------------------------ --}}
            <div class="lg:col-span-1">
                <div class="flex items-center gap-2">
                    @isset($logo)
                        {{ $logo }}
                    @else
                        <x-auth.application-logo class="h-8 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
                    @endisset
                    <span class="text-base font-semibold">{{ $brand }}</span>
                </div>

                @if ($tagline)
                    <p class="mt-3 max-w-xs text-sm text-slate-500 dark:text-slate-400">
                        {{ $tagline }}
                    </p>
                @endif
            </div>

            {{-- Link columns ----------------------------------------------- --}}
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-3">
                @foreach ($columns as $column)
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ $column['title'] ?? '' }}
                        </h3>
                        <ul class="mt-4 space-y-2">
                            @foreach (($column['links'] ?? []) as $link)
                                <li>
                                    <a href="{{ $link['href'] ?? '#' }}"
                                       class="text-sm text-slate-500 transition hover:text-indigo-600
                                              dark:text-slate-400 dark:hover:text-indigo-400">
                                        {{ $link['label'] ?? '' }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        {{ $slot ?? '' }}

        {{-- Bottom bar ------------------------------------------------------- --}}
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t
                    border-slate-200 pt-8 sm:flex-row dark:border-slate-800">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                &copy; {{ now()->year }} {{ $copyright }}
            </p>

            @isset($legal)
                <div class="flex items-center gap-4">{{ $legal }}</div>
            @endisset
        </div>
    </div>
</footer>