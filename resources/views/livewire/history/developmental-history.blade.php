@php
    $kindStyle = [
        'screening' => ['tone' => 'screening', 'line' => 'bg-screen'],
        'followup' => ['tone' => 'screening', 'line' => 'bg-screen'],
        'observation' => ['tone' => 'obs', 'line' => 'bg-obs'],
        'appointment' => ['tone' => 'child', 'line' => 'bg-child'],
        'profile' => ['tone' => 'home', 'line' => 'bg-home'],
    ];
    $kindIcons = [
        'screening' => 'clipboard-document-check',
        'followup' => 'clipboard-document-list',
        'observation' => 'document-text',
        'appointment' => 'calendar',
        'profile' => 'user-plus',
    ];
    $hasMoreFilters = $observer !== '' || $environment !== '' || $from !== '' || $to !== '';
@endphp

<div class="mx-auto w-full max-w-4xl space-y-8">
    {{-- Header --}}
    <section x-data="tilt(3)" aria-labelledby="journey-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-child-soft px-5 py-6 sm:px-10 sm:py-9">
        <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-1 sm:flex" aria-hidden="true">
            <x-illustration name="map-pin" class="c-bob size-16 -rotate-6" />
            <x-illustration name="sprout" class="c-bob size-20" />
        </div>
        <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:gap-6">
            <x-child-avatar :child="$child" size="lg" class="ring-4 ring-surface max-sm:!size-14" />
            <div class="min-w-0 sm:pe-40">
                <h1 id="journey-heading" class="text-3xl text-ink sm:text-4xl">{{ __(':name\'s Journey', ['name' => $child->display_name]) }}</h1>
                <p class="mt-2 max-w-prose text-ink-soft">{{ __('Every screening, observation and appointment in one line, newest first. Each record keeps its own source and is never merged with another.') }}</p>
            </div>
        </div>
        <div class="relative mt-5 flex flex-wrap gap-2">
            <flux:button :href="route('observations.compare')" size="sm" icon="arrows-right-left" wire:navigate>{{ __('Compare observers') }}</flux:button>
            <flux:button :href="route('child.report')" size="sm" icon="document-arrow-down" wire:navigate>{{ __('Make a report') }}</flux:button>
        </div>
    </section>

    {{-- Filters --}}
    <section aria-label="{{ __('Filter the journey') }}" class="space-y-3">
        <fieldset>
            <legend class="sr-only">{{ __('Show these records') }}</legend>
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($kindLabels as $key => $label)
                    <label wire:key="kind-{{ $key }}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-dashed border-line-strong px-4 text-[0.9375rem] font-medium text-ink-muted transition-colors select-none hover:text-ink has-checked:border-solid has-checked:border-primary has-checked:bg-surface has-checked:text-ink has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="checkbox" value="{{ $key }}" wire:model.live="kinds" class="sr-only">
                        <flux:icon :name="$kindIcons[$key]" variant="micro" class="size-4" aria-hidden="true" />
                        <flux:icon.check variant="micro" class="hidden size-4 text-signal [label:has(:checked)_&]:inline" aria-hidden="true" />
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <details class="c-help rounded-2xl border border-line bg-surface" @if ($hasMoreFilters) open @endif>
            <summary class="flex min-h-12 cursor-pointer items-center gap-3 rounded-2xl px-4 py-2 font-medium text-ink hover:bg-surface-muted">
                <flux:icon.funnel variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
                <span class="flex-1">{{ __('More filters: who, where and when') }}</span>
                @if ($hasMoreFilters)
                    <x-meta soft>{{ __('On') }}</x-meta>
                @endif
                <flux:icon.chevron-down variant="mini" class="c-help-chevron size-5 text-ink-muted" aria-hidden="true" />
            </summary>
            <div class="grid gap-4 px-4 pt-2 pb-5 sm:grid-cols-2">
                <flux:select wire:model.live="observer" :label="__('Observer')">
                    <flux:select.option value="">{{ __('Everyone') }}</flux:select.option>
                    @foreach ($roles as $role)
                        <flux:select.option :value="$role->value">{{ __('Only :role', ['role' => mb_strtolower($role->label())]) }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="environment" :label="__('Where it was seen')">
                    <flux:select.option value="">{{ __('All environments') }}</flux:select.option>
                    @foreach ($environments as $place)
                        <flux:select.option :value="$place->value">{{ $place->label() }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model.live="from" type="date" :label="__('From')" />
                <flux:input wire:model.live="to" type="date" :label="__('To')" />
            </div>
        </details>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-ink-muted" aria-live="polite">
                {{ collect([trans_choice(':count record|:count records', $count)])->concat(collect($roles)->filter(fn ($role) => ($roleCounts[$role->value] ?? 0) > 0)->map(fn ($role) => __(':count from the :role', ['count' => $roleCounts[$role->value], 'role' => mb_strtolower($role->label())])))->implode(', ') }}
            </p>
            @if ($isFiltered)
                <flux:button size="sm" variant="ghost" icon="arrow-uturn-left" wire:click="resetFilters">{{ __('Show everything') }}</flux:button>
            @endif
        </div>
    </section>

    {{-- The journey --}}
    <div wire:loading.class="opacity-60" class="transition-opacity">
        @forelse ($entriesByMonth as $month => $entries)
            @php
                $monthStart = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfDay();
                $ageThen = (int) $child->date_of_birth->diffInMonths($monthStart->copy()->endOfMonth());
            @endphp
            <section wire:key="month-{{ $month }}" aria-labelledby="month-{{ $month }}" class="relative ps-14 sm:ps-16 {{ $loop->last ? '' : 'pb-4' }}">
                {{-- The journey line --}}
                <span class="absolute start-[1.3rem] top-3 bottom-0 w-1 rounded-full bg-rule sm:start-[1.55rem]" aria-hidden="true"></span>
                <span class="absolute start-[0.85rem] top-1.5 size-5 rounded-full border-4 border-paper bg-ink sm:start-[1.1rem]" aria-hidden="true"></span>

                <h2 id="month-{{ $month }}" class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <span class="font-display text-xl text-ink">{{ $monthStart->translatedFormat('F Y') }}</span>
                    @if ($ageThen >= 0)
                        <span class="text-sm text-ink-muted">{{ __(':name was :age', ['name' => $child->display_name, 'age' => trans_choice(':count month old|:count months old', $ageThen)]) }}</span>
                    @endif
                </h2>

                <ol class="mt-4 space-y-3 pb-6">
                    @foreach ($entries as $entry)
                        @php
                            $style = $kindStyle[$entry['kind']] ?? $kindStyle['profile'];
                            $role = \App\Enums\ChildMemberRole::tryFrom((string) $entry['role']);
                            $source = str_replace(' · ', ', ', $entry['source']);
                            $detail = str_replace(' · ', ', ', (string) $entry['detail']);
                            $tag = $entry['url'] ? 'a' : 'div';
                        @endphp
                        <li wire:key="entry-{{ $month }}-{{ $loop->index }}" data-kind="{{ $entry['kind'] }}" class="relative">
                            <x-icon-circle :icon="$entry['icon']" :tone="$style['tone']" class="absolute -start-[3.1rem] top-3.5 ring-4 ring-paper sm:-start-[3.35rem]" />
                            <{{ $tag }} @if ($entry['url']) href="{{ $entry['url'] }}" wire:navigate @endif
                                @class([
                                    'group/row relative block overflow-hidden rounded-2xl border border-line bg-surface p-4 ps-5 sm:p-5 sm:ps-6',
                                    'transition hover:-translate-y-px hover:border-line-strong hover:shadow-sm' => $entry['url'],
                                ])>
                                <span class="absolute inset-y-0 start-0 w-1.5 {{ $style['line'] }}" aria-hidden="true"></span>
                                <div class="flex items-start gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                            <span class="font-medium text-ink">{{ $entry['title'] }}</span>
                                            <time datetime="{{ $entry['date']->toDateString() }}" class="shrink-0 text-sm text-ink-muted tabular-nums">{{ $entry['date']->translatedFormat('j M') }}</time>
                                        </div>
                                        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm text-ink-muted">
                                            @if ($entry['kind'] === 'observation' && $role)
                                                <x-source-badge :role="$role" />
                                                <span class="min-w-0">{{ $source }}</span>
                                            @else
                                                <span class="min-w-0">{{ __('Source: :source', ['source' => $source]) }}</span>
                                            @endif
                                        </div>
                                        @if ($detail !== '')
                                            <p class="mt-2 max-w-prose text-[0.9375rem] leading-relaxed text-ink-soft">{{ $detail }}</p>
                                        @endif
                                    </div>
                                    @if ($entry['url'])
                                        <flux:icon.chevron-right variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted transition-transform group-hover/row:translate-x-0.5" aria-hidden="true" />
                                    @endif
                                </div>
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ol>
            </section>
        @empty
            <x-empty-state illustration="search" :heading="__('Nothing matches these filters')" :description="__('Try showing more kinds of record, or a wider date range.')">
                @if ($isFiltered)
                    <flux:button size="sm" wire:click="resetFilters">{{ __('Show everything') }}</flux:button>
                @endif
            </x-empty-state>
        @endforelse

        @if ($count > 0 && ! $isFiltered)
            <p class="flex items-center gap-3 ps-14 text-sm text-ink-muted sm:ps-16">
                <x-illustration name="balloon" class="size-8" />
                {{ __('That\'s the start of :name\'s Journey in Cognitia.', ['name' => $child->display_name]) }}
            </p>
        @endif
    </div>
</div>
