<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['title' => __('Early autism screening support')])
    </head>
    <body class="min-h-screen bg-white text-zinc-800 antialiased dark:bg-zinc-900 dark:text-zinc-100">
        <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
            <x-app-logo href="{{ route('home') }}" />

            <nav class="flex items-center gap-2">
                @auth
                    <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" variant="primary">{{ __('Open dashboard') }}</flux:button>
                @else
                    <flux:button :href="route('login')" variant="ghost">{{ __('Log in') }}</flux:button>
                    <flux:button :href="route('register')" variant="primary">{{ __('Register') }}</flux:button>
                @endauth
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-6">
            <section class="py-16 lg:py-24">
                <flux:badge color="blue" class="mb-6">{{ __('Web-based expert system') }}</flux:badge>
                <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-zinc-900 sm:text-5xl dark:text-white">
                    {{ __('Structured early screening support for autism spectrum disorder') }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg text-zinc-600 dark:text-zinc-300">
                    {{ __('Cognitia helps parents complete the M-CHAT-R toddler screening checklist, explains the result with transparent IF–THEN rules, and brings together independent observations from caregivers and educators in one secure place.') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <flux:button :href="route('register')" variant="primary">{{ __('Get started') }}</flux:button>
                    <flux:button :href="route('about-screening')" variant="ghost" icon-trailing="arrow-right">{{ __('About the screening') }}</flux:button>
                </div>
            </section>

            <section class="grid gap-6 pb-16 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'clipboard-document-check', 'title' => __('Parent-led screening'), 'text' => __('The parent completes the M-CHAT-R for children aged 16–30 months and receives an immediate preliminary result.')],
                    ['icon' => 'light-bulb', 'title' => __('Explainable reasoning'), 'text' => __('A rule-based inference engine shows exactly which rules fired and why. No machine learning is used.')],
                    ['icon' => 'users', 'title' => __('Multiple observers'), 'text' => __('Parents invite caregivers and educators, who each record their own observations from different environments.')],
                    ['icon' => 'shield-check', 'title' => __('Parent stays in control'), 'text' => __('Only the parent sees the full profile and results, and can revoke an observer\'s access at any time.')],
                    ['icon' => 'archive-box', 'title' => __('Reproducible history'), 'text' => __('Every screening is stored with the exact instrument and rule versions used, so past results never change.')],
                    ['icon' => 'heart', 'title' => __('Not a diagnosis'), 'text' => __('Cognitia supports early identification and referral. Diagnosis is always made by qualified professionals.')],
                ] as $feature)
                    <div class="rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">
                        <flux:icon :name="$feature['icon']" class="size-6 text-zinc-500" />
                        <h2 class="mt-4 font-semibold text-zinc-900 dark:text-white">{{ $feature['title'] }}</h2>
                        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">{{ $feature['text'] }}</p>
                    </div>
                @endforeach
            </section>
        </main>

        <footer class="border-t border-zinc-200 py-8 text-center text-xs text-zinc-500 dark:border-zinc-800">
            {{ __('Cognitia: Web-Based Expert System for Autism Spectrum Disorder (Early Detection). Final Year Project, Universiti Tun Hussein Onn Malaysia.') }}
        </footer>

        @fluxScripts
    </body>
</html>
