{{-- Light / dark / system theme picker. The choice is stored by Flux and applied before the page paints, so there is no flash. --}}
<div x-data {{ $attributes }}>
    <flux:dropdown position="bottom" align="end">
        <button type="button" class="flex size-10 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-sunken hover:text-ink" aria-label="{{ __('Change theme') }}" data-test="theme-switcher">
            <flux:icon.sun class="size-5 dark:hidden" aria-hidden="true" />
            <flux:icon.moon class="hidden size-5 dark:block" aria-hidden="true" />
        </button>

        <flux:menu class="min-w-44">
            <flux:menu.heading>{{ __('Theme') }}</flux:menu.heading>
            @foreach (['light' => ['sun', __('Light')], 'dark' => ['moon', __('Dark')], 'system' => ['computer-desktop', __('System')]] as $mode => [$icon, $label])
                <flux:menu.item :icon="$icon" x-on:click="$flux.appearance = '{{ $mode }}'">
                    <span class="flex-1">{{ $label }}</span>
                    <flux:icon.check variant="micro" class="ms-3 text-accent-content" x-show="$flux.appearance === '{{ $mode }}'" />
                </flux:menu.item>
            @endforeach
        </flux:menu>
    </flux:dropdown>
</div>
