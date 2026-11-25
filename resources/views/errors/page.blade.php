<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <main class="relative flex min-h-dvh items-center justify-center overflow-hidden px-6 py-16">
            <div aria-hidden="true" class="pointer-events-none absolute -end-32 -top-32 size-[28rem] rounded-full bg-lavender-200/50 blur-3xl dark:bg-lavender-500/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-40 -start-24 size-[26rem] rounded-full bg-peach-200/40 blur-3xl dark:bg-peach-500/10"></div>

            <div class="relative w-full max-w-md text-center">
                <a href="{{ url('/') }}" class="mx-auto flex w-fit items-center gap-2 font-display text-lg font-bold tracking-tight text-ink">
                    <span class="flex size-9 items-center justify-center rounded-[10px] bg-linear-to-br from-teal-600 to-teal-800 text-white dark:from-teal-300 dark:to-teal-500 dark:text-teal-950">
                        <x-app-logo-icon class="size-5" />
                    </span>
                    {{ config('app.name', 'Cognitia') }}
                </a>

                <div class="c-card mt-10 p-8">
                    @isset($scene)
                        <x-scene :name="$scene" decorative eager class="mx-auto mb-4 w-40" />
                    @endisset
                    <div class="font-display text-6xl font-semibold tracking-tight text-accent-content">{{ $code }}</div>
                    <h1 class="mt-4 font-display text-2xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
                    <p class="mx-auto mt-2 max-w-sm leading-relaxed text-ink-muted">{{ $message }}</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-2">
                        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="inline-flex h-10 items-center gap-2 rounded-lg border border-line bg-surface px-4 text-sm font-medium text-ink shadow-xs transition hover:border-line-strong">
                            <flux:icon.arrow-left variant="micro" />{{ __('Go back') }}
                        </a>
                        <a href="{{ url('/dashboard') }}" class="inline-flex h-10 items-center gap-2 rounded-lg bg-accent px-4 text-sm font-medium text-accent-foreground shadow-xs transition hover:opacity-90">
                            <flux:icon.home variant="micro" />{{ __('Dashboard') }}
                        </a>
                    </div>
                </div>

                <p class="mt-6 text-xs text-ink-muted">{{ __('Preliminary screening support only. Cognitia does not diagnose.') }}</p>
                @isset($scene)
                    <x-illustration-credit class="mt-2 text-ink-muted" />
                @endisset
            </div>
        </main>
    </body>
</html>
