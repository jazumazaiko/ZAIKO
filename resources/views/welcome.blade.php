{{--
|--------------------------------------------------------------------------
| Welcome page
|--------------------------------------------------------------------------
| Every section below is a configurable component. To re-skin the page you
| only ever need to:
|
|   1. edit config/theme.php, or
|   2. pass different props to the components below.
|
| No component internals need to change.
|--------------------------------------------------------------------------
--}}

<x-welcome-layout :title="config('app.name').' — '.config('theme.brand.tagline')">

    {{-- ================================================================= --}}
    {{-- Sidebar (off-canvas, toggled from the navbar hamburger)           --}}
    {{-- ================================================================= --}}
    <x-welcome.sidebar :links="config('theme.sidebar.links')" title="Navigate">
        <x-slot:footer>
            <x-welcome.button href="/dashboard" size="sm" block icon="home">
                {{ __('Go to dashboard') }}
            </x-welcome.button>
        </x-slot:footer>
    </x-welcome.sidebar>

    {{-- ================================================================= --}}
    {{-- Navigation bar                                                    --}}
    {{-- ================================================================= --}}
    <x-welcome.navbar :links="config('theme.navigation')">
        <x-slot:logo>
            <x-auth.application-logo class="h-8 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
        </x-slot:logo>

        <x-slot:actions>
            <x-welcome.theme-toggle />

            @auth
                <x-welcome.button :href="route('dashboard')" variant="secondary" size="sm">
                    {{ __('Dashboard') }}
                </x-welcome.button>
            @else
                @if (Route::has('login'))
                    <x-welcome.button :href="route('login')" variant="ghost" size="sm">
                        {{ __('Log in') }}
                    </x-welcome.button>
                @endif

                @if (Route::has('register'))
                    <x-welcome.button :href="route('register')" variant="primary" size="sm">
                        {{ __('Register') }}
                    </x-welcome.button>
                @endif
            @endauth
        </x-slot:actions>
    </x-welcome.navbar>

    <main>
        {{-- ============================================================= --}}
        {{-- Hero                                                          --}}
        {{-- ============================================================= --}}
        <x-welcome.hero
            :eyebrow="config('theme.hero.eyebrow')"
            :title="config('theme.hero.title')"
            :subtitle="config('theme.hero.subtitle')"
            align="center"
            size="lg"
        >
            <x-slot:logo>
                <x-auth.application-logo class="mx-auto h-16 w-auto fill-current text-white/90" />
            </x-slot:logo>

            <x-slot:actions>
                <x-welcome.button
                    type="button"
                    variant="secondary"
                    size="lg"
                    icon="arrow-right"
                    icon-trailing="arrow-right"
                    x-data
                    @click="$dispatch('open-modal', 'welcome-modal')"
                >
                    {{ __('See the modal') }}
                </x-welcome.button>

                <x-welcome.button href="#features" variant="ghost" size="lg"
                             class="text-white hover:bg-white/10 dark:text-white dark:hover:bg-white/10">
                    {{ __('Explore features') }}
                </x-welcome.button>
            </x-slot:actions>
        </x-welcome.hero>

        {{-- ============================================================= --}}
        {{-- Feature cards                                                 --}}
        {{-- ============================================================= --}}
        <section id="features" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">
                    {{ __('Everything is a component') }}
                </h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
                    {{ __('Swap a prop, change a config value — the markup takes care of itself.') }}
                </p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('theme.cards', []) as $card)
                    <x-welcome.card
                        :title="$card['title']"
                        :subtitle="$card['subtitle']"
                        :variant="$card['variant'] ?? 'default'"
                        hover
                        class="h-full"
                    >
                        <x-slot:header>
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg
                                         bg-indigo-50 text-indigo-600
                                         dark:bg-indigo-500/10 dark:text-indigo-400">
                                <x-welcome.icon :name="$card['icon'] ?? 'sparkles'" size="lg" />
                            </span>
                        </x-slot:header>

                        {{ $card['body'] }}

                        <x-slot:footer>
                            <a href="#"
                               class="inline-flex items-center gap-1 text-sm font-semibold
                                      text-indigo-600 hover:text-indigo-500
                                      dark:text-indigo-400 dark:hover:text-indigo-300">
                                {{ __('Learn more') }}
                                <x-welcome.icon name="arrow-right" size="xs" />
                            </a>
                        </x-slot:footer>
                    </x-welcome.card>
                @endforeach
            </div>
        </section>

        {{-- ============================================================= --}}
        {{-- Button variants + Livewire demo                               --}}
        {{-- ============================================================= --}}
        <section id="pricing" class="border-y border-slate-200 bg-white py-20
                                     dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">

                    {{-- Button matrix -------------------------------------- --}}
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                            {{ __('One button, eight variants') }}
                        </h2>
                        <p class="mt-3 text-slate-600 dark:text-slate-400">
                            {{ __('Sizes, icons, loading states and polymorphic rendering — all through props.') }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <x-welcome.button variant="primary"   icon="sparkles">{{ __('Primary') }}</x-welcome.button>
                            <x-welcome.button variant="secondary">{{ __('Secondary') }}</x-welcome.button>
                            <x-welcome.button variant="danger"    icon="trash">{{ __('Danger') }}</x-welcome.button>
                            <x-welcome.button variant="success"   icon="check">{{ __('Success') }}</x-welcome.button>
                            <x-welcome.button variant="warning">{{ __('Warning') }}</x-welcome.button>
                            <x-welcome.button variant="ghost">{{ __('Ghost') }}</x-welcome.button>
                            <x-welcome.button variant="outline">{{ __('Outline') }}</x-welcome.button>
                            <x-welcome.button variant="link">{{ __('Link') }}</x-welcome.button>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <x-welcome.button size="xs">{{ __('Extra small') }}</x-welcome.button>
                            <x-welcome.button size="sm">{{ __('Small') }}</x-welcome.button>
                            <x-welcome.button size="md">{{ __('Medium') }}</x-welcome.button>
                            <x-welcome.button size="lg">{{ __('Large') }}</x-welcome.button>
                            <x-welcome.button size="md" loading>{{ __('Loading') }}</x-welcome.button>
                        </div>
                    </div>

                    {{-- Livewire newsletter -------------------------------- --}}
                    <x-welcome.card variant="elevated" padding="p-8">
                        <x-slot:header>
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg
                                         bg-indigo-50 text-indigo-600
                                         dark:bg-indigo-500/10 dark:text-indigo-400">
                                <x-welcome.icon name="bolt" size="lg" />
                            </span>
                        </x-slot:header>

                        <h3 class="text-lg font-semibold">{{ __('Livewire, only where it counts') }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                            {{ __('This form hits the server because it needs to — everything else on this page is pure Alpine.') }}
                        </p>

                        @if (class_exists(\App\Livewire\Welcome\NewsletterSignup::class))
                            <div class="mt-6">
                                @livewire('welcome.newsletter-signup')
                            </div>
                        @endif
                    </x-welcome.card>
                </div>
            </div>
        </section>
    </main>

    {{-- ================================================================= --}}
    {{-- Modal                                                             --}}
    {{-- ================================================================= --}}
    <x-welcome.modal name="welcome-modal" max-width="lg" focusable>
        <x-slot:title>{{ __('Fully customizable dialog') }}</x-slot:title>

        <p class="text-sm leading-6 text-slate-600 dark:text-slate-400">
            {{ __('This modal is keyboard trapped, closes on ESC, dispatches open/close events on window, and accepts title, body and footer slots.') }}
        </p>

        <x-slot:footer>
            <x-welcome.button variant="secondary" size="sm" x-data @click="$dispatch('close-modal', 'welcome-modal')">
                {{ __('Cancel') }}
            </x-welcome.button>
            <x-welcome.button variant="primary" size="sm" x-data @click="$dispatch('close-modal', 'welcome-modal')">
                {{ __('Got it') }}
            </x-welcome.button>
        </x-slot:footer>
    </x-welcome.modal>

    {{-- ================================================================= --}}
    {{-- Footer                                                            --}}
    {{-- ================================================================= --}}
    <x-welcome.footer />
</x-welcome-layout>