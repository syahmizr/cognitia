{{-- Nothing here yet: a friendly illustration, what belongs here, and the one action that fills it. --}}
@props(['icon' => 'inbox', 'illustration' => null, 'heading', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center gap-2 rounded-2xl bg-surface-muted px-6 py-10 text-center') }}>
    @if ($illustration)
        <x-illustration :name="$illustration" class="size-16" />
    @else
        <x-icon-circle :icon="$icon" size="lg" />
    @endif
    <h2 class="mt-2 font-display text-xl text-ink">{{ $heading }}</h2>
    @if ($description)
        <p class="max-w-[48ch] text-base leading-relaxed text-ink-soft">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-3 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
