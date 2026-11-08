@props(['heading', 'subheading' => null])

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <flux:heading size="xl" level="1">{{ $heading }}</flux:heading>

        @if ($subheading)
            <flux:subheading size="lg" class="mt-1">{{ $subheading }}</flux:subheading>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
