@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <a href="#main" class="sr-only z-50 rounded-lg bg-surface px-4 py-2 text-sm font-medium shadow focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('Skip to content') }}</a>

        <header x-data="{ open: false, scrolled: false }" x-init="scrolled = window.scrollY > 8" @scroll.window="scrolled = window.scrollY > 8"
            :class="scrolled ? 'border-line bg-canvas/85 shadow-xs backdrop-blur-md' : 'border-transparent bg-transparent'"
            class="sticky top-0 z-40 border-b transition-[background-color,border-color,box-shadow] duration-200">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
                <x-app-logo href="{{ route('home') }}" />

                <nav class="hidden items-center gap-1 md:flex" aria-label="{{ __('Main') }}">
                    @foreach ([
                        [route('home').'#how-it-works', __('How it works')],
                        [route('home').'#features', __('Features')],
                        [route('home').'#privacy', __('Privacy')],
                        [route('home').'#faq', __('FAQ')],
                        [route('about-screening'), __('About the screening')],
                    ] as [$url, $label])
                        <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-muted transition hover:bg-surface-sunken hover:text-ink">{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-1.5">
                    <x-theme-switcher />
                    @auth
                        <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" variant="primary" size="sm" class="max-sm:hidden">{{ __('Open dashboard') }}</flux:button>
                    @else
                        <flux:button :href="route('login')" variant="ghost" size="sm" class="max-sm:hidden">{{ __('Log in') }}</flux:button>
                        <flux:button :href="route('register')" variant="primary" size="sm" class="max-sm:hidden">{{ __('Get started') }}</flux:button>
                    @endauth
                    <button type="button" class="flex size-9 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-sunken hover:text-ink md:hidden"
                        @click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu" aria-label="{{ __('Menu') }}">
                        <flux:icon.bars-3 x-show="! open" />
                        <flux:icon.x-mark x-show="open" x-cloak />
                    </button>
                </div>
            </div>

            <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity.duration.150ms @click.outside="open = false"
                class="border-t border-line bg-canvas px-4 pb-5 pt-3 shadow-lg md:hidden">
                <nav class="grid gap-1" aria-label="{{ __('Mobile') }}">
                    @foreach ([
                        [route('home').'#how-it-works', __('How it works')],
                        [route('home').'#features', __('Features')],
                        [route('home').'#privacy', __('Privacy')],
                        [route('home').'#faq', __('FAQ')],
                        [route('about-screening'), __('About the screening')],
                    ] as [$url, $label])
                        <a href="{{ $url }}" @click="open = false" class="rounded-lg px-3 py-3 text-base font-medium text-ink-soft hover:bg-surface-sunken">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    @auth
                        <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" variant="primary" class="col-span-2">{{ __('Open dashboard') }}</flux:button>
                    @else
                        <flux:button :href="route('login')">{{ __('Log in') }}</flux:button>
                        <flux:button :href="route('register')" variant="primary">{{ __('Get started') }}</flux:button>
                    @endauth
                </div>
            </div>
        </header>

        <main id="main">
            {{ $slot }}
        </main>

        <footer class="border-t border-line bg-surface">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <x-app-logo href="{{ route('home') }}" />
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-ink-muted">{{ __('A web-based expert system for autism spectrum disorder early detection support. Built for parents, caregivers and educators.') }}</p>
                </div>
                @foreach ([
                    __('Product') => [[route('home').'#how-it-works', __('How it works')], [route('home').'#features', __('Features')], [route('home').'#faq', __('FAQ')]],
                    __('Learn') => [[route('about-screening'), __('About the screening')], [route('home').'#privacy', __('Privacy & security')], [route('home').'#screening', __('Screening process')]],
                    __('Account') => [[route('login'), __('Log in')], [route('register'), __('Create an account')]],
                ] as $heading => $links)
                    <div>
                        <h2 class="text-sm font-semibold text-ink">{{ $heading }}</h2>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($links as [$url, $label])
                                <li><a href="{{ $url }}" class="text-ink-muted transition hover:text-ink">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-line">
                <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-6 text-xs text-ink-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <span>{{ __('Preliminary screening support only. Cognitia does not diagnose autism or any other condition.') }}</span>
                    <span>{{ __('Final Year Project · Universiti Tun Hussein Onn Malaysia') }}</span>
                </div>
            </div>
        </footer>

        @livewireScripts
        @fluxScripts
    </body>
</html>
