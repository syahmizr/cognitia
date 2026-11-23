@props([
    'title',
    'description',
])

<div class="flex w-full flex-col gap-1.5">
    <h1 class="font-display text-2xl font-semibold tracking-tight text-ink sm:text-[1.75rem]">{{ $title }}</h1>
    <p class="text-[0.9375rem] text-ink-muted">{{ $description }}</p>
</div>
