<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
            {{-- Brand panel --}}
            <aside class="relative hidden overflow-hidden bg-teal-900 p-12 text-teal-50 lg:flex lg:flex-col lg:justify-between dark:bg-teal-950">
                <div aria-hidden="true" class="pointer-events-none absolute -end-32 -top-32 size-[28rem] rounded-full bg-lavender-400/25 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-40 -start-24 size-[26rem] rounded-full bg-peach-400/20 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:radial-gradient(#fff_1px,transparent_1px)] [background-size:22px_22px]"></div>

                <a href="{{ route('home') }}" class="relative flex w-fit items-center gap-3 font-display text-xl font-bold tracking-tight text-white" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-white/12 ring-1 ring-inset ring-white/20 backdrop-blur">
                        <x-app-logo-icon class="size-6 text-white" />
                    </span>
                    {{ config('app.name', 'Cognitia') }}
                </a>

                <div class="relative max-w-md">
                    <h2 class="font-display text-4xl font-semibold leading-[1.1] tracking-tight text-white">{{ __('Understanding every child, together.') }}</h2>
                    <p class="mt-4 text-lg leading-relaxed text-teal-100/85">{{ __('Screening information and observations from the people who know your child best, in one calm, parent-controlled place.') }}</p>

                    {{-- Illustrative preview of the multi-observer idea (decorative, no real data) --}}
                    <div class="mt-10 space-y-2.5" aria-hidden="true">
                        @foreach ([
                            ['home', __('Parent'), __('At home'), 'bg-teal-300/20 text-teal-100'],
                            ['academic-cap', __('Educator'), __('At childcare'), 'bg-lavender-300/25 text-lavender-100'],
                            ['heart', __('Caregiver'), __('In daily care'), 'bg-peach-300/25 text-peach-100'],
                        ] as [$icon, $role, $place, $chip])
                            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.06] p-3 backdrop-blur-sm" style="margin-inline-start: {{ $loop->index * 1.25 }}rem">
                                <span class="flex size-9 items-center justify-center rounded-xl {{ $chip }}"><flux:icon :name="$icon" variant="mini" /></span>
                                <div class="text-sm">
                                    <div class="font-medium text-white">{{ $role }}</div>
                                    <div class="text-xs text-teal-100/70">{{ $place }}</div>
                                </div>
                                <span class="ms-auto me-1 h-1.5 w-16 rounded-full bg-white/15"></span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="relative flex items-center gap-2 text-xs text-teal-100/70">
                    <flux:icon.shield-check variant="micro" />{{ __('Preliminary screening support only. Cognitia does not provide a diagnosis.') }}
                </p>
            </aside>

            {{-- Form panel --}}
            <main class="relative flex flex-col px-6 py-8 sm:px-10">
                <div class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-bold tracking-tight text-ink lg:invisible" wire:navigate>
                        <span class="flex size-9 items-center justify-center rounded-[10px] bg-linear-to-br from-teal-600 to-teal-800 text-white dark:from-teal-300 dark:to-teal-500 dark:text-teal-950">
                            <x-app-logo-icon class="size-5" />
                        </span>
                        {{ config('app.name', 'Cognitia') }}
                    </a>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('home') }}" class="hidden rounded-lg px-3 py-2 text-sm text-ink-muted transition hover:text-ink sm:block" wire:navigate>{{ __('Back to home') }}</a>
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
