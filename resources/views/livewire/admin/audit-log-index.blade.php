<div class="mx-auto w-full max-w-5xl space-y-6">
    <header>
        <h1 class="text-3xl text-ink sm:text-4xl">{{ __('Audit log') }}</h1>
        <p class="mt-2 max-w-prose text-ink-soft">{{ __('Security-relevant activity across Cognitia. Entries record who did what and when, never observation or screening content.') }}</p>
    </header>

    <div class="flex flex-wrap items-center gap-2">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search action or user…')" clearable :aria-label="__('Search action or user')" />
        </div>
        <flux:select wire:model.live="category" class="sm:w-60" :aria-label="__('Kind of activity')">
            <flux:select.option value="">{{ __('All activity') }}</flux:select.option>
            @foreach ($categories as $key => $label)
                <flux:select.option :value="$key">{{ __($label) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div wire:loading.class="opacity-60" class="transition-opacity">
        @forelse ($logs->groupBy(fn ($log) => $log->created_at->toDateString()) as $day => $entries)
            <section wire:key="day-{{ $day }}" class="mb-8" aria-labelledby="day-{{ $day }}">
                <h2 id="day-{{ $day }}" class="font-display text-lg text-ink">{{ \Illuminate\Support\Carbon::parse($day)->isToday() ? __('Today') : \Illuminate\Support\Carbon::parse($day)->translatedFormat('l, j F Y') }}</h2>
                <ol class="mt-3 divide-y divide-line overflow-hidden rounded-[1.5rem] border border-line bg-surface">
                    @foreach ($entries as $log)
                        @php
                            $event = \App\Support\AuditEvents::describe($log);
                            $subject = \App\Support\AuditEvents::subject($log);
                            $details = \App\Support\AuditEvents::details($log);
                        @endphp
                        <li wire:key="log-{{ $log->id }}" class="flex gap-4 px-4 py-4 sm:px-5">
                            <x-icon-circle :icon="$event['icon']" :tone="$event['tone']" />
                            <div class="min-w-0 flex-1">
                                <p class="text-ink">
                                    <span class="font-medium">{{ $log->actor?->name ?? __('System / deleted account') }}</span>
                                    <span class="text-ink-soft">{{ mb_strtolower(mb_substr($event['label'], 0, 1)).mb_substr($event['label'], 1) }}</span>
                                </p>
                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-muted">
                                    <time datetime="{{ $log->created_at->toIso8601String() }}" title="{{ $log->created_at->translatedFormat('j M Y, g:i:s a') }}">{{ $log->created_at->format('g:i a') }}</time>
                                    @if ($subject)
                                        <span>{{ $subject }}</span>
                                    @endif
                                    @foreach ($details as $detail)
                                        <span>{{ $detail }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <x-meta class="hidden shrink-0 self-start font-mono text-xs md:inline-flex">{{ $log->action }}</x-meta>
                        </li>
                    @endforeach
                </ol>
            </section>
        @empty
            <x-empty-state illustration="search" :heading="__('No activity matches your filters.')" />
        @endforelse

        {{ $logs->links() }}
    </div>
</div>
