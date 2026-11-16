<div class="mx-auto w-full max-w-4xl animate-enter">
    @php($snapshot = $assessment->result_snapshot)
    @php($finalOutcome = $assessment->finalOutcome())

    <flux:breadcrumbs class="mb-4 print:hidden">
        <flux:breadcrumbs.item :href="route('assessments.index')" wire:navigate>{{ __('Results & history') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $assessment->completed_at?->format('j M Y') }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :heading="__('Screening result')"
        :subheading="__(':name · :age months · completed :date', ['name' => $assessment->child->display_name, 'age' => $assessment->child_age_months, 'date' => $assessment->completed_at?->format('j M Y, g:i a')])">
        <x-slot:actions>
            <flux:button icon="printer" onclick="window.print()" class="print:hidden">{{ __('Print summary') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    {{-- Headline: current status of this screening --}}
    <div @class([
        'rounded-2xl border p-6',
        'border-teal-200 bg-teal-50 dark:border-teal-800 dark:bg-teal-950' => ! $finalOutcome?->isReferral() && $finalOutcome !== \App\Enums\ScreeningOutcome::FollowupRequired,
        'border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950' => $finalOutcome === \App\Enums\ScreeningOutcome::FollowupRequired,
        'border-rose-200 bg-rose-50 dark:border-rose-800 dark:bg-rose-950' => $finalOutcome?->isReferral(),
    ])>
        <div class="flex flex-wrap items-start gap-6">
            <div class="text-center">
                <div class="text-5xl font-bold text-zinc-900 dark:text-white">{{ $assessment->total_score }}<span class="text-xl font-normal text-zinc-500">/20</span></div>
                <flux:text class="text-xs">{{ __('M-CHAT-R total score') }}</flux:text>
            </div>
            <div class="min-w-0 flex-1 space-y-2">
                <div class="flex flex-wrap gap-2">
                    <flux:badge :color="$assessment->risk_level?->color()">{{ $assessment->risk_level?->label() }}</flux:badge>
                    @if ($followup)
                        <flux:badge :color="$followup->outcome->isReferral() ? 'red' : 'green'">{{ $followup->outcome->label() }}</flux:badge>
                    @endif
                </div>
                <flux:heading size="lg">{{ $followup ? $followup->result_snapshot['recommendation']['title'] : $snapshot['recommendation']['title'] }}</flux:heading>
                <flux:text class="text-zinc-700 dark:text-zinc-200">{{ $followup ? $followup->result_snapshot['recommendation']['recommendation_text'] : $snapshot['recommendation']['recommendation_text'] }}</flux:text>
            </div>
        </div>
    </div>

    @if ($canRecordFollowup)
        <flux:callout icon="clipboard-document-list" class="mt-4 print:hidden">
            <flux:callout.heading>{{ __('Next step: M-CHAT-R/F Follow-Up interview') }}</flux:callout.heading>
            <flux:callout.text>{{ __('A trained professional conducts the Follow-Up interview about the :count item(s) your child did not pass. Once it has been done, record the PASS/FAIL results here to complete the screening.', ['count' => count($snapshot['failed_items'])]) }}</flux:callout.text>
            <x-slot:actions>
                <flux:button :href="route('assessments.followup', $assessment)" variant="primary" size="sm" wire:navigate>{{ __('Record Follow-Up results') }}</flux:button>
            </x-slot:actions>
        </flux:callout>
    @endif

    {{-- Plain-language explanation and next steps --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading>{{ __('What this result means') }}</flux:heading>
            <flux:text class="mt-2 text-sm leading-relaxed">{{ $finalOutcome?->plainExplanation() }}</flux:text>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                <flux:text class="text-xs uppercase tracking-wide">{{ __('Follow-up status') }}</flux:text>
                <flux:badge size="sm" :color="$followupStatus['tone']">{{ $followupStatus['label'] }}</flux:badge>
            </div>
            <flux:text class="mt-1 text-sm">{{ $followupStatus['description'] }}</flux:text>
            @if ($followupStatus['type'] && ! $followupStatus['appointment'])
                <flux:button class="mt-3 print:hidden" size="sm" icon="plus" :href="route('appointments.index', ['type' => $followupStatus['type']->value, 'assessment' => $assessment->id])" wire:navigate>
                    {{ __('Record the :type appointment', ['type' => mb_strtolower($followupStatus['type']->label())]) }}
                </flux:button>
            @endif
        </div>

        <x-referral-guidance :urgent="$finalOutcome !== null && ($finalOutcome->isReferral() || $finalOutcome === \App\Enums\ScreeningOutcome::FollowupRequired)" class="print:hidden" />
    </div>

    <x-screening-disclaimer class="mt-4" />

    {{-- Summary --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Respondent') }}</flux:text>
            <div class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $assessment->completedBy?->name ?? __('Former account') }}</div>
            <flux:text class="text-sm">{{ __('Parent') }}</flux:text>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Follow-Up status') }}</flux:text>
            <div class="mt-1 font-medium text-zinc-900 dark:text-white">
                @if ($followup)
                    {{ __('Recorded :date', ['date' => $followup->interviewed_on->format('j M Y')]) }}
                @elseif ($assessment->outcome === \App\Enums\ScreeningOutcome::FollowupRequired)
                    {{ __('Awaiting Follow-Up') }}
                @else
                    {{ __('Not required') }}
                @endif
            </div>
            <flux:text class="text-sm">{{ $finalOutcome?->label() }}</flux:text>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Compared with previous') }}</flux:text>
            @if ($previous)
                @php($difference = (int) $assessment->total_score - (int) $previous->total_score)
                <div class="mt-1 font-medium text-zinc-900 dark:text-white">
                    {{ $difference === 0 ? __('Same score') : ($difference > 0 ? __(':n higher', ['n' => $difference]) : __(':n lower', ['n' => abs($difference)])) }}
                </div>
                <flux:text class="text-sm">{{ __('Previous: :score/20 on :date', ['score' => $previous->total_score, 'date' => $previous->completed_at?->format('j M Y')]) }}</flux:text>
            @else
                <div class="mt-1 font-medium text-zinc-900 dark:text-white">{{ __('First screening') }}</div>
            @endif
        </div>
    </div>

    {{-- Reasoning --}}
    <flux:heading size="lg" class="mt-10 mb-3">{{ __('How this result was produced') }}</flux:heading>
    <flux:card class="space-y-5">
        <ol class="relative space-y-5 border-s border-zinc-200 ps-6 dark:border-zinc-700">
            <li>
                <span class="absolute -start-2 mt-1 size-4 rounded-full border-2 border-white bg-accent dark:border-zinc-900"></span>
                <p class="font-medium text-zinc-900 dark:text-white">{{ __('1. Official item scoring') }}</p>
                <flux:text class="text-sm">{{ __('Each answer that indicates risk scores 1 point (for most items “Tidak”; for items 2, 5 and 12 “Ya”). Total = :score.', ['score' => $assessment->total_score]) }}</flux:text>
                <flux:text class="text-sm">{{ __('At-risk items: :items', ['items' => $snapshot['failed_items'] === [] ? __('none') : implode(', ', $snapshot['failed_items'])]) }}</flux:text>
            </li>
            <li>
                <span class="absolute -start-2 mt-1 size-4 rounded-full border-2 border-white bg-accent dark:border-zinc-900"></span>
                <p class="font-medium text-zinc-900 dark:text-white">{{ __('2. Facts given to the inference engine') }}</p>
                <flux:text class="text-sm">{{ __('Total score = :score · Child age = :age months', ['score' => $assessment->total_score, 'age' => $assessment->child_age_months]) }}</flux:text>
            </li>
            <li>
                <span class="absolute -start-2 mt-1 size-4 rounded-full border-2 border-white bg-accent dark:border-zinc-900"></span>
                <p class="font-medium text-zinc-900 dark:text-white">{{ __('3. Rules fired') }}</p>
                <div class="mt-2 space-y-2">
                    @foreach (array_merge($snapshot['fired_rules'], $followup ? $followup->result_snapshot['fired_rules'] : []) as $rule)
                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                            <div class="flex flex-wrap items-center gap-2">
                                <flux:badge size="sm" color="teal">{{ $rule['code'] }}</flux:badge>
                                <span class="text-sm font-medium">{{ $rule['name'] }}</span>
                            </div>
                            <code class="mt-2 block text-xs text-zinc-700 dark:text-zinc-300">{{ $rule['statement'] }}</code>
                            <flux:text class="mt-1 text-sm">{{ $rule['explanation'] }}</flux:text>
                            @if ($rule['source_reference'])
                                <flux:text class="mt-1 text-xs">{{ __('Source: :source', ['source' => $rule['source_reference']]) }}</flux:text>
                            @endif
                        </div>
                    @endforeach
                </div>
            </li>
            @if ($followup)
                <li>
                    <span class="absolute -start-2 mt-1 size-4 rounded-full border-2 border-white bg-accent dark:border-zinc-900"></span>
                    <p class="font-medium text-zinc-900 dark:text-white">{{ __('4. Follow-Up interview') }}</p>
                    <flux:text class="text-sm">
                        {{ __('Interview on :date:interviewer. Items still failed: :count.', ['date' => $followup->interviewed_on->format('j M Y'), 'interviewer' => $followup->interviewer_name ? ' '.__('by :name', ['name' => $followup->interviewer_name]) : '', 'count' => $followup->fail_count]) }}
                    </flux:text>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($followup->itemResults->sortBy('checklistItem.item_number') as $itemResult)
                            <flux:badge size="sm" :color="$itemResult->result === \App\Enums\FollowupItemResult::Fail ? 'red' : 'green'">
                                {{ __('Item :n', ['n' => $itemResult->checklistItem->item_number]) }}: {{ $itemResult->result->label() }}
                            </flux:badge>
                        @endforeach
                    </div>
                </li>
            @endif
        </ol>

        <flux:text class="text-xs">
            {{ __('Knowledge base used: :instrument (:instrumentVersion); rule set :ruleSet (:ruleSetVersion); :algorithm. This result is stored exactly as generated and is not affected by later changes to the knowledge base.', [
                'instrument' => $snapshot['instrument']['name'],
                'instrumentVersion' => $snapshot['instrument']['version_label'],
                'ruleSet' => $snapshot['rule_set']['name'],
                'ruleSetVersion' => $snapshot['rule_set']['version_label'],
                'algorithm' => $assessment->scoring_algorithm_version ?? __('original scoring procedure'),
            ]) }}
        </flux:text>
    </flux:card>

    {{-- Observations --}}
    <div class="mt-10 mb-3 flex flex-wrap items-end justify-between gap-2">
        <flux:heading size="lg">{{ __('Observations from the :days days before this screening', ['days' => $observationWindowDays]) }}</flux:heading>
        <flux:link :href="route('observations.index')" wire:navigate class="text-sm print:hidden">{{ __('All observations') }}</flux:link>
    </div>
    <flux:text class="mb-3 text-sm">{{ __('Supplementary context only. Observations are not part of the M-CHAT-R and were not used in the score.') }}</flux:text>

    @forelse ($relatedObservations as $report)
        <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="related-{{ $report->id }}"
            class="mb-2 block rounded-lg border border-zinc-200 bg-white p-4 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:hover:bg-zinc-800">
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <flux:badge size="sm">{{ $report->observer_role->label() }}</flux:badge>
                <span class="font-medium">{{ $report->observer_name }}</span>
                <span class="text-zinc-500">· {{ $report->environment->label() }} · {{ $report->observed_on->format('j M Y') }}</span>
            </div>
        </a>
    @empty
        <flux:text class="text-sm">{{ __('No observations were recorded in this period.') }}</flux:text>
    @endforelse

    {{-- Answers --}}
    <flux:heading size="lg" class="mt-10 mb-3">{{ __('Answers') }}</flux:heading>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="ps-4">#</flux:table.column>
                <flux:table.column>{{ __('Question') }}</flux:table.column>
                <flux:table.column>{{ __('Answer') }}</flux:table.column>
                <flux:table.column>{{ __('Scored') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                    <flux:table.row :key="'response-'.$response->id">
                        <flux:table.cell class="ps-4">{{ $response->checklistItem->item_number }}</flux:table.cell>
                        <flux:table.cell class="max-w-md whitespace-normal">{{ $response->checklistItem->question_text }}</flux:table.cell>
                        <flux:table.cell>{{ $response->answer->label() }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($response->is_risk)
                                <flux:badge size="sm" color="amber">{{ __('At risk (1)') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="zinc">0</flux:badge>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </div>

    <flux:text class="mt-6 text-center text-xs">{{ $snapshot['instrument']['copyright_notice'] }}</flux:text>
</div>
