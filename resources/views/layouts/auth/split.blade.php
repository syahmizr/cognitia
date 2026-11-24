<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
            {{-- Brand panel: a licensed photo with the promise beneath it --}}
            <aside class="relative hidden flex-col gap-8 bg-child-soft p-10 lg:flex">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-3 font-display text-xl text-ink" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-primary text-on-primary">
                        <x-app-logo-icon class="size-6" />
                    </span>
                    {{ config('app.name', 'Cognitia') }}
                </a>

                <div class="relative flex-1">
                    <img src="{{ asset('images/landing/grandma-cat.jpg') }}" width="900" height="572" alt="{{ __('A grandmother and a child gently petting a white cat') }}"
                        class="h-full max-h-[26rem] w-full rounded-[2rem] object-cover shadow-lg">
                    <div class="absolute -bottom-6 start-6 flex items-center gap-3 rounded-2xl bg-surface px-4 py-3 shadow-lg" aria-hidden="true">
                        @foreach (['parent', 'educator', 'caregiver'] as $role)
                            <x-source-badge :role="$role" class="text-sm" />
                        @endforeach
                    </div>
                </div>

                <div class="max-w-md pt-4">
                    <h2 class="text-4xl leading-[1.1] text-ink">{{ __('Understanding every child, together.') }}</h2>
                    <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ __('Screening information and observations from the people who know your child best, in one calm, parent-controlled place.') }}</p>
                </div>

                <p class="flex items-center gap-2 text-sm text-ink-muted">
                    <flux:icon.shield-check variant="micro" class="size-4" aria-hidden="true" />{{ __('Preliminary screening support only. Cognitia does not provide a diagnosis.') }}
                </p>
            </aside>

            {{-- Form panel --}}
            <main class="relative flex flex-col px-6 py-8 sm:px-10">
                <div class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg text-ink lg:invisible" wire:navigate>
                        <span class="flex size-9 items-center justify-center rounded-[10px] bg-primary text-on-primary">
                            <x-app-logo-icon class="size-5" />
                        </span>
                        {{ config('app.name', 'Cognitia') }}
                    </a>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('home') }}" class="hidden rounded-lg px-3 py-2 text-sm text-ink-muted transition hover:text-ink sm:block" wire:navigate>{{ __('Back to home') }}</a>
                        <x-language-switch />
                        <x-theme-switcher />
                    </div>
                </div>

                <div class="flex flex-1 items-center justify-center py-10">
                    <div class="w-full max-w-sm animate-enter">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center text-xs text-ink-muted lg:hidden">{{ __('Preliminary screening support only. Cognitia does not provide a diagnosis.') }}</p>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
