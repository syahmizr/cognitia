<div>
    <flux:dropdown position="bottom" align="end">
        <button type="button"
            class="relative flex size-9 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-sunken hover:text-ink"
            aria-label="{{ trans_choice('Notifications, :count item|Notifications, :count items', count($notices)) }}">
            <flux:icon.bell class="size-5" />
            @if ($notices !== [])
                <span @class([
                    'absolute end-1.5 top-1.5 flex min-w-4 items-center justify-center rounded-full px-1 text-[10px] font-semibold leading-4 ring-2 ring-canvas',
                    'bg-warning text-white dark:text-zinc-950' => $urgentCount > 0,
                    'bg-accent text-accent-foreground' => $urgentCount === 0,
                ])>{{ count($notices) }}</span>
            @endif
        </button>

        <div popover="manual" class="w-[min(24rem,calc(100vw-2rem))] overflow-hidden rounded-xl border border-line bg-surface shadow-lg">

            <div class="flex items-center justify-between border-b border-line px-4 py-3">
                <div>
                    <div class="font-display text-sm font-semibold text-ink">{{ __('Notifications') }}</div>
                    <div class="text-xs text-ink-muted">{{ __('Next steps based on your current records') }}</div>
                </div>
                @if ($notices !== [])
                    <span class="rounded-full bg-surface-sunken px-2 py-0.5 text-xs font-medium text-ink-soft">{{ count($notices) }}</span>
                @endif
            </div>

            <div class="max-h-96 divide-y divide-line overflow-y-auto">
                @forelse ($notices as $notice)
                    <div class="flex gap-3 px-4 py-3" wire:key="notice-{{ $loop->index }}">
                        <x-notice-icon :tone="$notice['tone']" :icon="$notice['icon']" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm leading-snug text-ink-soft">{{ $notice['text'] }}</p>
                            @if ($notice['url'])
                                <a href="{{ $notice['url'] }}" wire:navigate class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold text-accent-content hover:underline">
                                    {{ $notice['action'] }} <flux:icon.arrow-right variant="micro" />
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center px-6 py-10 text-center">
                        <div class="flex size-11 items-center justify-center rounded-full bg-success-soft text-success-ink">
                            <flux:icon.check />
                        </div>
                        <div class="mt-3 text-sm font-medium text-ink">{{ __('You\'re all caught up') }}</div>
                        <div class="mt-1 text-xs text-ink-muted">{{ __('New next steps appear here when something needs your attention.') }}</div>
                    </div>
                @endforelse
            </div>
        </div>
    </flux:dropdown>
</div>
