{{-- Save a public Learning Hub page to this device for reading without a connection. --}}
@props(['url', 'title'])

<div x-data="offlineSave(@js($url), @js($title))" x-show="supported" x-cloak data-read-skip {{ $attributes->class('inline-flex flex-wrap items-center gap-2') }}>
    <button type="button" x-on:click="toggle()" x-bind:disabled="busy" x-bind:aria-pressed="saved ? 'true' : 'false'"
        class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted aria-pressed:bg-obs-soft disabled:opacity-60">
        <flux:icon.arrow-down-tray variant="micro" class="size-4" aria-hidden="true" />
        <span x-text="busy ? @js(__('Saving...')) : (saved ? @js(__('Saved for offline')) : @js(__('Save for offline')))">{{ __('Save for offline') }}</span>
    </button>
    <span x-show="failed" class="text-sm text-ink-muted" role="status">{{ __('Could not save. Check your connection and try again.') }}</span>
</div>
