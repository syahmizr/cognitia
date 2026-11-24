<div>
    <flux:dropdown position="bottom" align="end">
        <button type="button"
            class="relative flex size-10 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-sunken hover:text-ink"
            aria-label="{{ trans_choice('Notifications, :count item|Notifications, :count items', count($notices)) }}">
            <flux:icon.bell class="size-5" aria-hidden="true" />
            @if ($notices !== [])
                <span class="absolute end-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-ink px-1 text-[11px] leading-4 font-semibold text-canvas tabular-nums ring-2 ring-canvas">{{ count($notices) }}</span>
            @endif
        </button>

        <div popover="manual" class="w-[min(24rem,calc(100vw-2rem))] overflow-hidden rounded-xl border border-line bg-surface shadow-lg">
            <div class="border-b border-ink px-4 py-3">
                <div class="font-display text-base font-bold text-ink">{{ __('Notifications') }}</div>
                <div class="text-sm text-ink-muted">{{ __('Next steps based on your current records') }}</div>
            </div>

            <div class="max-h-96 divide-y divide-line overflow-y-auto">
                @forelse ($notices as $notice)
                    <div class="flex gap-3 px-4 py-3" wire:key="notice-{{ $loop->index }}">
                        <x-notice-icon :tone="$notice['tone']" :icon="$notice['icon']" size="sm" class="mt-0.5" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm leading-snug text-ink-soft">{{ $notice['text'] }}</p>
                            @if ($notice['url'])
                                <a href="{{ $notice['url'] }}" wire:navigate class="mt-1.5 inline-block text-sm font-semibold text-ink underline underline-offset-4">{{ $notice['action'] }}</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center px-6 py-10 text-center">
                        <flux:icon.check-circle class="size-7 text-signal" aria-hidden="true" />
                        <div class="mt-3 text-sm font-semibold text-ink">{{ __('You\'re all caught up') }}</div>
                        <div class="mt-1 text-sm text-ink-muted">{{ __('New next steps appear here when something needs your attention.') }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </flux:dropdown>
</div>
