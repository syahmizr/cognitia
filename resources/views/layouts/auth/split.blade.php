<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-zinc-950">
        <div class="grid min-h-dvh lg:grid-cols-2">
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-teal-900 p-12 text-teal-50 lg:flex">
                <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-teal-800/60"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-16 size-80 rounded-full bg-teal-950/50"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3 text-lg font-semibold text-white" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-lg bg-white/10">
                        <x-app-logo-icon class="size-6 text-white" />
                    </span>
                    {{ config('app.name', 'Cognitia') }}
                </a>

                <div class="relative max-w-md space-y-8">
                    <div>
                        <h2 class="text-3xl font-semibold leading-tight text-white">{{ __('Early screening support, built around your child.') }}</h2>
                        <p class="mt-3 text-teal-100/90">{{ __('A structured, explainable expert system for parents, caregivers and educators.') }}</p>
                    </div>

                    <ul class="space-y-4 text-sm">
                        @foreach ([
                            ['icon' => 'clipboard-document-check', 'text' => __('Guided M-CHAT-R screening for children aged 16–30 months')],
                            ['icon' => 'light-bulb', 'text' => __('Transparent IF–THEN reasoning, with no machine learning')],
                            ['icon' => 'shield-check', 'text' => __('The parent decides who can see and contribute')],
                        ] as $point)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-md bg-white/10">
                                    <flux:icon :name="$point['icon']" variant="micro" class="text-teal-100" />
                                </span>
                                <span class="text-teal-50">{{ $point['text'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="relative text-xs text-teal-200/80">{{ __('Preliminary screening support only. Cognitia does not provide a diagnosis.') }}</p>
            </aside>

            <main class="flex items-center justify-center px-6 py-12">
                <div class="w-full max-w-sm space-y-6 animate-enter">
                    <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 font-semibold text-zinc-900 lg:hidden dark:text-white" wire:navigate>
                        <span class="flex size-9 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                            <x-app-logo-icon class="size-5" />
                        </span>
                        {{ config('app.name', 'Cognitia') }}
                    </a>

                    {{ $slot }}
                </div>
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
