@props(['icon' => 'inbox', 'heading', 'description' => null])

<div {{ $attributes->class('relative flex flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-line-strong bg-surface px-6 py-12 text-center') }}>
    <div class="relative">
        <div class="absolute -inset-3 rounded-full bg-accent-soft/60 blur-md" aria-hidden="true"></div>
        <div class="relative flex size-14 items-center justify-center rounded-2xl border border-line bg-surface text-accent-content shadow-sm">
            <flux:icon :name="$icon" />
        </div>
    </div>
    <h3 class="mt-5 font-display text-base font-semibold text-ink">{{ $heading }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-ink-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-6 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
