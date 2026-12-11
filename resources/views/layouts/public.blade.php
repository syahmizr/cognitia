@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="isolate min-h-screen bg-canvas text-ink">
        <x-ambient variant="public" />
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
                        [route('learn.index'), __('Learning Hub')],
                        [route('help'), __('Help centre')],
                    ] as [$url, $label])
                        <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-muted transition hover:bg-surface-sunken hover:text-ink">{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-1.5">
                    <x-language-switch />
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
                        [route('learn.index'), __('Learning Hub')],
                        [route('help'), __('Help centre')],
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

        <x-learning-state />
        <div x-data="connection" x-show="! online" x-cloak role="status" class="bg-watch-soft px-4 py-2 text-center text-sm text-ink">
            {{ __('You are offline. Learning Hub pages you saved still open.') }}
        </div>

        <main id="main">
            {{ $slot }}
        </main>

        <footer class="relative mt-8 overflow-hidden bg-primary text-on-primary">
            {{-- A soft wave where the page meets the footer. --}}
            <svg class="block h-10 w-full text-canvas sm:h-16" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
                <path fill="currentColor" d="M0 0h1440v32c-120 26-260 44-420 40S700 34 520 30 180 54 0 70V0z" />
            </svg>

            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <x-illustration name="balloon" class="c-bob absolute top-16 right-[6%] hidden size-20 md:block" style="--c-rot: 8deg" />
                <x-illustration name="sprout" class="c-bob absolute bottom-24 left-[3%] hidden size-16 md:block [animation-delay:-3s]" />
                <x-illustration name="sparkles" class="c-bob absolute top-28 left-[42%] hidden size-10 lg:block [animation-delay:-5s]" />
                <div class="absolute -right-24 -bottom-24 size-80 rounded-full bg-on-primary/5"></div>
                <div class="absolute -top-10 left-1/4 size-56 rounded-full bg-on-primary/5"></div>
            </div>

            <div class="relative mx-auto max-w-6xl px-4 pt-6 pb-10 sm:px-6">
                <div class="flex flex-col items-start justify-between gap-6 rounded-[2rem] bg-on-primary/10 p-6 sm:flex-row sm:items-center sm:p-8">
                    <div class="flex items-center gap-4">
                        <x-illustration name="smile" class="size-14 shrink-0" />
                        <div>
                            <p class="font-display text-2xl text-on-primary">{{ __('Every child, seen together.') }}</p>
                            <p class="mt-1 text-on-primary/80">{{ __('Start with one screening, then add what others notice.') }}</p>
                        </div>
                    </div>
                    @auth
                        <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" class="!bg-on-primary !text-primary">{{ __('Open dashboard') }}</flux:button>
                    @else
                        <flux:button :href="route('register')" class="!bg-on-primary !text-primary" icon-trailing="arrow-right">{{ __('Create a free account') }}</flux:button>
                    @endauth
                </div>

                <div class="mt-12 grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                    <div>
                        <a href="{{ route('home') }}" class="flex w-fit items-center gap-3 font-display text-xl text-on-primary">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-on-primary text-primary"><x-app-logo-icon class="size-6" /></span>
                            {{ config('app.name', 'Cognitia') }}
                        </a>
                        <p class="mt-4 max-w-xs leading-relaxed text-on-primary/75">{{ __('A web-based expert system for autism spectrum disorder early detection support. Built for parents, caregivers and educators.') }}</p>
                    </div>
                    @foreach ([
                        __('Product') => [[route('home').'#how-it-works', __('How it works')], [route('home').'#features', __('Features')], [route('home').'#faq', __('FAQ')]],
                        __('Learn') => [[route('learn.index'), __('Learning Hub')], [route('learn.show', 'understanding-screening'), __('About the screening')], [route('help'), __('Help centre')], [route('home').'#privacy', __('Privacy & security')], [route('home').'#screening', __('Screening process')]],
                        __('Account') => [[route('login'), __('Log in')], [route('register'), __('Create an account')]],
                    ] as $heading => $links)
                        <div>
                            <h2 class="font-display text-lg text-on-primary">{{ $heading }}</h2>
                            <ul class="mt-3 space-y-1">
                                @foreach ($links as [$url, $label])
                                    <li><a href="{{ $url }}" class="inline-flex min-h-10 items-center text-on-primary/75 transition-colors hover:text-on-primary">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 flex flex-col gap-2 border-t border-on-primary/15 pt-6 text-sm text-on-primary/70 sm:flex-row sm:items-center sm:justify-between">
                    <span>{{ __('Preliminary screening support only. Cognitia does not diagnose autism or any other condition.') }}</span>
                    <span>{{ __('Final Year Project · Universiti Tun Hussein Onn Malaysia') }}</span>
                </div>
                <x-illustration-credit class="mt-3 text-on-primary/60" />
            </div>
        </footer>

        @livewireScripts
        @fluxScripts
    </body>
</html>
