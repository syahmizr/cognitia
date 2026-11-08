<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :heading="__('Results & history')" :subheading="__('Every M-CHAT-R screening completed for :name.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>
                {{ $draft ? __('Continue screening') : __('New screening') }}
            </flux:button>
        </x-slot:actions>
    </x-page-header>

    @if ($draft)
        <flux:callout icon="pause-circle" variant="warning" class="mb-6">
            <flux:callout.text>{{ __('An unfinished screening is saved (:done answered).', ['done' => $draft->responses_count]) }}</flux:callout.text>
            <x-slot:actions>
                <flux:button :href="route('screening.show', $draft)" size="sm" wire:navigate>{{ __('Resume') }}</flux:button>
            </x-slot:actions>
        </flux:callout>
    @endif

    @if ($assessments->isEmpty())
        <x-empty-state icon="clipboard-document-check" :heading="__('No screenings yet')"
            :description="__('Completed M-CHAT-R screenings will appear here, so you can review results and changes over time.')">
            <flux:button :href="route('screening.create')" variant="primary" wire:navigate>{{ __('Start the first screening') }}</flux:button>
        </x-empty-state>
    @else
        <flux:card class="mb-6">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <flux:heading>{{ __('M-CHAT-R total score over time') }}</flux:heading>
                    <flux:text class="text-sm">{{ __('Dashed lines mark the published score bands (0–2 low, 3–7 medium, 8–20 high).') }}</flux:text>
                </div>
            </div>
            <x-bar-chart :items="$chartItems" :max="20" unit="/20" :label="__('M-CHAT-R total score per screening')"
                :bands="[['value' => 2.5, 'label' => __('Low ≤ 2')], ['value' => 7.5, 'label' => __('Medium ≤ 7')]]" />
        </flux:card>

        <div class="mb-3 flex items-center justify-between gap-2">
            <flux:heading size="lg">{{ trans_choice(':count screening|:count screenings', $assessments->count()) }}</flux:heading>
            <flux:select wire:model.live="sort" size="sm" class="w-40">
                <flux:select.option value="newest">{{ __('Newest first') }}</flux:select.option>
                <flux:select.option value="oldest">{{ __('Oldest first') }}</flux:select.option>
            </flux:select>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column class="ps-4">{{ __('Date') }}</flux:table.column>
                    <flux:table.column>{{ __('Age') }}</flux:table.column>
                    <flux:table.column>{{ __('Score') }}</flux:table.column>
                    <flux:table.column>{{ __('Risk level') }}</flux:table.column>
                    <flux:table.column>{{ __('Outcome') }}</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($assessments as $assessment)
                        <flux:table.row :key="'assessment-'.$assessment->id">
                            <flux:table.cell class="ps-4">{{ $assessment->completed_at?->format('j M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ __(':age months', ['age' => $assessment->child_age_months]) }}</flux:table.cell>
                            <flux:table.cell>{{ $assessment->total_score }}/20</flux:table.cell>
                            <flux:table.cell><flux:badge size="sm" :color="$assessment->risk_level?->color()">{{ $assessment->risk_level?->label() }}</flux:badge></flux:table.cell>
                            <flux:table.cell class="whitespace-normal">{{ $assessment->finalOutcome()?->label() }}</flux:table.cell>
                            <flux:table.cell align="end">
                                <flux:button size="sm" variant="ghost" icon-trailing="chevron-right" :href="route('assessments.show', $assessment)" wire:navigate>{{ __('View') }}</flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    @endif
</div>
