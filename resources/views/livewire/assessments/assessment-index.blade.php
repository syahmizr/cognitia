<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :eyebrow="__('Assessment history')" :heading="__('Results & history')" :subheading="__('Every screening completed for :name, M-CHAT-R and AQ-Child.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button :href="route('child.report')" icon="document-arrow-down" wire:navigate>{{ __('PDF report') }}</flux:button>
            <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>
                {{ $draft ? __('Continue screening') : __('New screening') }}
            </flux:button>
        </x-slot:actions>
    </x-page-header>

    @if ($draft)
        <div class="c-card mb-6 flex flex-wrap items-center gap-4 p-4">
            <x-notice-icon tone="amber" icon="pause-circle" />
            <p class="min-w-48 flex-1 text-sm text-ink-soft">{{ __('An unfinished screening is saved (:done answered).', ['done' => $draft->responses_count]) }}</p>
            <flux:button :href="route('screening.show', $draft)" size="sm" icon="play" wire:navigate>{{ __('Resume') }}</flux:button>
        </div>
    @endif

    @if ($totalCount === 0)
        <x-empty-state icon="clipboard-document-check" :heading="__('No screenings yet')"
            :description="__('Completed screenings, M-CHAT-R or AQ-Child, will appear here so you can review results and changes over time.')">
            <flux:button :href="route('screening.create')" variant="primary" wire:navigate>{{ __('Start the first screening') }}</flux:button>
        </x-empty-state>
    @else
        @if ($mchatCount > 1)
            <div class="c-card mb-6 p-6">
                <div class="mb-5">
                    <h2 class="font-display text-base font-semibold text-ink">{{ __('M-CHAT-R total score over time') }}</h2>
                    <p class="text-sm text-ink-muted">{{ __('Dashed lines mark the published score bands (0 to 2 low, 3 to 7 medium, 8 to 20 high).') }}</p>
                </div>
                <x-bar-chart :items="$chartItems" :max="20" unit="/20" :label="__('M-CHAT-R total score per screening')"
                    :bands="[['value' => 2.5, 'label' => __('Low ≤ 2')], ['value' => 7.5, 'label' => __('Medium ≤ 7')]]" />
            </div>
        @else
            {{-- One screening is not a trend; a chart with a single bar says nothing. --}}
            <div class="mb-6 flex items-center gap-4 rounded-[1.5rem] bg-surface-muted p-5">
                <x-illustration name="chart-bar" class="size-12 shrink-0" />
                <p class="text-[0.9375rem] text-ink-soft">{{ __('When :name has more than one screening, a chart here will show the scores side by side.', ['name' => $child->display_name]) }}</p>
            </div>
        @endif

        {{-- Filters, useful only once there is more than one screening --}}
        <div @class(['c-card mb-4 p-4', 'hidden' => $totalCount < 2 && ! $isFiltered])>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_1fr_auto] lg:items-end">
                <flux:select wire:model.live="risk" :label="__('Risk level')" size="sm">
                    <flux:select.option value="">{{ __('All levels') }}</flux:select.option>
                    @foreach ($riskLevels as $level)
                        <flux:select.option :value="$level->value">{{ $level->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model.live="instrument" :label="__('Instrument version')" size="sm">
                    <flux:select.option value="">{{ __('All versions') }}</flux:select.option>
                    @foreach ($instruments as $version)
                        <flux:select.option :value="$version->id">{{ $version->shortName() }}, {{ $version->languageName() }} ({{ $version->version_label }})</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model.live="from" type="date" :label="__('From')" size="sm" />
                <flux:input wire:model.live="to" type="date" :label="__('To')" size="sm" />
                <flux:select wire:model.live="sort" :label="__('Order')" size="sm" class="lg:w-36">
                    <flux:select.option value="newest">{{ __('Newest first') }}</flux:select.option>
                    <flux:select.option value="oldest">{{ __('Oldest first') }}</flux:select.option>
                </flux:select>
            </div>
            @if ($isFiltered)
                <div class="mt-3 flex items-center justify-between gap-2 border-t border-line pt-3 text-sm">
                    <span class="text-ink-muted">{{ __('Showing :shown of :total screenings', ['shown' => $assessments->count(), 'total' => $totalCount]) }}</span>
                    <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="resetFilters">{{ __('Clear filters') }}</flux:button>
                </div>
            @endif
        </div>

        <div wire:loading.class="opacity-60" class="space-y-3 transition-opacity">
            @forelse ($assessments as $assessment)
                <a href="{{ route('assessments.show', $assessment) }}" wire:navigate wire:key="assessment-{{ $assessment->id }}" class="c-card-link flex flex-wrap items-center gap-x-5 gap-y-3 p-4 sm:p-5">
                    <div class="w-20 shrink-0">
                        <div class="font-display text-3xl leading-none font-bold text-ink tabular-nums">{{ $assessment->total_score }}<span class="text-sm font-normal text-ink-muted">/{{ $assessment->maxScore() }}</span></div>
                        <div class="mt-1 text-sm text-ink-muted">{{ __('score') }}</div>
                    </div>
                    <div class="min-w-48 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex items-center gap-1.5 font-semibold text-ink"><flux:icon.calendar variant="micro" class="size-4 text-ink-muted" aria-hidden="true" />{{ $assessment->completed_at?->translatedFormat('j F Y') }}</span>
                            <x-assessment-status :assessment="$assessment" />
                        </div>
                        @if ($assessment->isAqChild())
                            <div class="mt-1 text-sm text-ink-soft">{{ __('Cut-off :n of :max', ['n' => $assessment->result_snapshot['aq']['cut_off'], 'max' => $assessment->maxScore()]) }}</div>
                        @else
                            <div class="mt-1 text-sm text-ink-soft">{{ $assessment->finalOutcome()?->label() }}</div>
                            <x-score-gauge :score="$assessment->total_score" compact class="mt-3 max-w-64" />
                        @endif
                        <div class="mt-2 text-sm text-ink-muted">{{ $assessment->instrumentVersion->shortName() }}, {{ $assessment->instrumentVersion->languageName() }}, {{ __(':age months', ['age' => $assessment->child_age_months]) }}, {{ $assessment->instrumentVersion->version_label }}</div>
                    </div>
                    <span class="flex items-center gap-1 text-sm font-semibold text-ink">{{ __('View') }}<flux:icon.chevron-right variant="mini" aria-hidden="true" /></span>
                </a>
            @empty
                <x-empty-state icon="funnel" :heading="__('No screenings match these filters')" :description="__('Try a different risk level or date range.')">
                    <flux:button size="sm" wire:click="resetFilters">{{ __('Clear filters') }}</flux:button>
                </x-empty-state>
            @endforelse
        </div>
    @endif
</div>
