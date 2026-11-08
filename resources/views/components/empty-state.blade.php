@props(['icon' => 'inbox', 'heading', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center justify-center rounded-xl border border-dashed border-zinc-300 bg-white px-6 py-12 text-center dark:border-zinc-700 dark:bg-zinc-900') }}>
    <div class="flex size-12 items-center justify-center rounded-full bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
        <flux:icon :name="$icon" />
    </div>
    <flux:heading class="mt-4">{{ $heading }}</flux:heading>
    @if ($description)
        <flux:text class="mt-1 max-w-sm">{{ $description }}</flux:text>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
