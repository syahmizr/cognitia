{{-- Nothing here yet: a friendly picture, what belongs here, and the one action that fills it. Pass `scene` for a family illustration (see App\Support\Scenes). --}}
@props(['icon' => 'inbox', 'illustration' => null, 'scene' => null, 'heading', 'description' => null])

<div {{ $attributes->class('relative flex flex-col items-center gap-2 overflow-hidden rounded-[1.75rem] bg-surface-muted px-6 py-10 text-center') }}>
    <svg class="pointer-events-none absolute -start-10 -top-12 size-40 text-surface opacity-70" viewBox="0 0 100 100" aria-hidden="true"><path fill="currentColor" d="M20 18C38 2 70 4 86 24s10 52-12 64-58 8-70-16S2 34 20 18z" /></svg>
    <svg class="pointer-events-none absolute -end-8 -bottom-10 size-32 text-surface opacity-60" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="50" fill="currentColor" /></svg>
    @if ($scene)
        <x-scene :name="$scene" decorative class="relative w-48 sm:w-56" />
    @elseif ($illustration)
        <x-illustration :name="$illustration" class="c-breathe relative size-16" />
    @else
        <x-icon-circle :icon="$icon" size="lg" class="relative" />
    @endif
    <h2 class="relative mt-2 font-display text-xl text-ink">{{ $heading }}</h2>
    @if ($description)
        <p class="relative max-w-[48ch] text-base leading-relaxed text-ink-soft">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="relative mt-3 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
