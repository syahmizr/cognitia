@props(['heading', 'subheading' => null, 'eyebrow' => null, 'icon' => null])

<div {{ $attributes->class('mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-4') }}>
    <div class="flex min-w-0 items-start gap-4">
        @if ($icon)
            <x-notice-icon tone="teal" :icon="$icon" size="lg" class="hidden sm:flex" />
        @endif

        <div class="min-w-0">
            @if ($eyebrow)
                <div class="c-eyebrow mb-1.5">{{ $eyebrow }}</div>
            @endif

            <h1 class="font-display text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem] sm:leading-9">{{ $heading }}</h1>

            @if ($subheading)
                <p class="mt-1.5 max-w-2xl text-[0.9375rem] leading-relaxed text-ink-muted">{{ $subheading }}</p>
            @endif
        </div>
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
