{{-- Page title block. `eyebrow` and `icon` are accepted for older call sites but no longer drawn: the heading says what the page is. --}}
@props(['heading', 'subheading' => null, 'eyebrow' => null, 'icon' => null])

<div {{ $attributes->class('mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-4') }}>
    <div class="min-w-0">
        <h1 class="font-display text-2xl font-bold tracking-[-0.03em] text-ink sm:text-3xl">{{ $heading }}</h1>

        @if ($subheading)
            <p class="mt-2 max-w-[65ch] text-base leading-relaxed text-ink-soft">{{ $subheading }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
