<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :eyebrow="__('Multi-observer timeline')" :heading="__('Developmental history')"
        :subheading="__('Every screening, Follow-Up, observation and appointment for :name, in date order. Each record keeps its own source.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button :href="route('observations.compare')" icon="arrows-right-left" wire:navigate>{{ __('Compare observers') }}</flux:button>
            <flux:button :href="route('child.report')" icon="document-arrow-down" variant="primary" wire:navigate>{{ __('Download report') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[17rem_1fr] lg:items-start">
        {{-- Filters --}}
        <aside class="c-card space-y-5 p-5 lg:sticky lg:top-20" aria-label="{{ __('Timeline filters') }}">
            <div class="flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-ink"><flux:icon.funnel variant="mini" class="text-ink-muted" />{{ __('Filters') }}</h2>
                @if ($isFiltered)
                    <button type="button" wire:click="resetFilters" class="text-xs font-medium text-accent-content hover:underline">{{ __('Reset') }}</button>
                @endif
            </div>

            <fieldset>
                <legend class="mb-2 text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ __('Category') }}</legend>
                <flux:checkbox.group wire:model.live="kinds" class="space-y-2">
                    @foreach ($kindLabels as $key => $label)
                        <flux:checkbox :value="$key" :label="$label" />
                    @endforeach
                </flux:checkbox.group>
            </fieldset>

            <flux:select wire:model.live="observer" :label="__('Observer')" size="sm">
                <flux:select.option value="">{{ __('Everyone') }}</flux:select.option>
                @foreach ($roles as $role)
                    <flux:select.option :value="$role->value">{{ __('Only :role', ['role' => mb_strtolower($role->label())]) }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="environment" :label="__('Environment')" size="sm">
                <flux:select.option value="">{{ __('All environments') }}</flux:select.option>
                @foreach ($environments as $place)
                    <flux:select.option :value="$place->value">{{ $place->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                <flux:input wire:model.live="from" type="date" :label="__('From')" size="sm" />
                <flux:input wire:model.live="to" type="date" :label="__('To')" size="sm" />
            </div>

            <div class="border-t border-line pt-4">
                <div class="mb-2 text-xs font-semibold uppercase tracking-wide text-ink-muted">{{ __('Sources') }}</div>
                <ul class="space-y-1.5">
                    @foreach ($roles as $role)
                        <li class="flex items-center justify-between text-sm">
                            <x-source-badge :role="$role" />
                            <span class="tabular-nums text-ink-muted">{{ $roleCounts[$role->value] ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs leading-relaxed text-ink-muted">{{ __('Observations are listed side by side and never merged or scored.') }}</p>
            </div>
        </aside>

        {{-- Timeline --}}
        <div wire:loading.class="opacity-60" class="min-w-0 transition-opacity">
            <div class="mb-4 text-sm text-ink-muted" aria-live="polite">{{ trans_choice(':count record|:count records', $count) }}</div>

            @forelse ($entriesByYear as $year => $entries)
                <section class="mb-8" wire:key="year-{{ $year }}">
                    <h2 class="sticky top-16 z-[5] mb-4 inline-flex rounded-full border border-line bg-canvas/90 px-3 py-1 font-display text-sm font-semibold text-ink backdrop-blur">{{ $year }}</h2>
                    <ol>
                        @foreach ($entries as $entry)
                            <x-timeline-item :entry="$entry" on="canvas" wire:key="entry-{{ $entry['kind'] }}-{{ $loop->parent->index }}-{{ $loop->index }}" />
                        @endforeach
                    </ol>
                </section>
            @empty
                <x-empty-state icon="clock" :heading="__('Nothing to show')" :description="__('Change the filters above, or start adding screenings and observations.')">
                    @if ($isFiltered)
                        <flux:button size="sm" wire:click="resetFilters">{{ __('Reset filters') }}</flux:button>
                    @endif
                </x-empty-state>
            @endforelse
        </div>
    </div>
</div>
