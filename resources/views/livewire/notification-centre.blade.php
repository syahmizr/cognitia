@php
    // Group the live next steps by what they are about, so a long list scans quickly.
    $categoryOf = fn (array $notice): string => match ($notice['key'] ?? '') {
        'draft', 'followup', 'referral', 'evaluation-missing', 'rescreen', 'rescreen-later', 'first-screening', 'not-eligible', 'window-closing' => 'screening',
        'appointment-soon', 'appointment-overdue' => 'appointments',
        'new-observations', 'first-observation', 'observation-due' => 'observations',
        default => 'people',
    };
    $categories = [
        'screening' => ['label' => __('Screening'), 'tone' => 'screening'],
        'appointments' => ['label' => __('Appointments'), 'tone' => 'child'],
        'observations' => ['label' => __('Observations'), 'tone' => 'obs'],
        'people' => ['label' => __('People and access'), 'tone' => 'home'],
    ];
    $grouped = collect($notices)->groupBy($categoryOf);
@endphp

<div>
    <flux:dropdown position="bottom" align="end">
        <button type="button"
            class="relative flex size-11 items-center justify-center rounded-full text-ink-muted transition-colors hover:bg-surface-sunken hover:text-ink"
            aria-label="{{ trans_choice('Notifications, :count item|Notifications, :count items', count($notices)) }}">
            <flux:icon.bell class="size-5" aria-hidden="true" />
            @if ($notices !== [])
                <span class="absolute end-1 top-1 flex min-w-4.5 items-center justify-center rounded-full bg-primary px-1 text-[11px] leading-4.5 font-semibold text-on-primary tabular-nums ring-2 ring-paper">{{ count($notices) }}</span>
            @endif
        </button>

        <div popover="manual" class="w-[min(26rem,calc(100vw-2rem))] overflow-hidden rounded-[1.5rem] border border-line bg-surface shadow-lg">
            <div class="border-b border-line px-5 py-4">
                <div class="font-display text-lg text-ink">{{ __('Notifications') }}</div>
                <div class="text-sm text-ink-muted">{{ __('Next steps based on your current records') }}</div>
            </div>

            <div class="max-h-[28rem] overflow-y-auto">
                @foreach ($categories as $key => $category)
                    @continue(! $grouped->has($key))
                    <section class="border-b border-line last:border-b-0" aria-label="{{ $category['label'] }}">
                        <h3 class="px-5 pt-3 text-sm font-medium text-ink-muted">{{ $category['label'] }}</h3>
                        <ul>
                            @foreach ($grouped[$key] as $notice)
                                <li class="flex gap-3 px-5 py-3" wire:key="notice-{{ $key }}-{{ $loop->index }}">
                                    <x-icon-circle :tone="$category['tone']" :icon="$notice['icon']" size="sm" class="mt-0.5" />
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[0.9375rem] leading-snug text-ink">{{ $notice['text'] }}</p>
                                        @if ($notice['url'])
                                            <a href="{{ $notice['url'] }}" wire:navigate class="mt-1.5 inline-flex min-h-8 items-center text-sm font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ $notice['action'] }}</a>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                @if ($notices === [])
                    <div class="flex flex-col items-center px-6 py-10 text-center">
                        <x-illustration name="smile" class="size-14" />
                        <div class="mt-3 font-medium text-ink">{{ __('You\'re all caught up') }}</div>
                        <div class="mt-1 text-sm text-ink-muted">{{ __('New next steps appear here when something needs your attention.') }}</div>
                    </div>
                @endif
            </div>

            <div class="border-t border-line px-5 py-3">
                <a href="{{ route('help') }}" wire:navigate class="inline-flex min-h-8 items-center gap-2 text-sm font-medium text-ink-soft hover:text-ink"><flux:icon.question-mark-circle variant="micro" class="size-4" aria-hidden="true" />{{ __('Help centre') }}</a>
            </div>
        </div>
    </flux:dropdown>
</div>
