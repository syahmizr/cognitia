@props(['icon' => 'inbox', 'heading', 'description' => null])

<div {{ $attributes->class('flex flex-col items-start gap-1 rounded-xl border border-line bg-surface-muted px-6 py-8') }}>
    <flux:icon :name="$icon" class="size-6 text-ink-muted" aria-hidden="true" />
    <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $heading }}</h2>
    @if ($description)
        <p class="max-w-prose text-base leading-relaxed text-ink-soft">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-4 flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</div>
