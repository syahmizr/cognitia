<div class="mx-auto w-full max-w-4xl space-y-10">
    @php
        $snapshot = $assessment->result_snapshot;
        $finalOutcome = $assessment->finalOutcome();
        $score = (int) $assessment->total_score;
        $recommendation = $followup ? $followup->result_snapshot['recommendation'] : $snapshot['recommendation'];
        $statusTone = fn (string $tone): ?string => match ($tone) {
            'green' => 'low',
            'amber' => 'med',
            'red' => 'high',
            default => null,
        };
        // Rule codes and formal statements are for the administrator; parents read the plain explanation.
        $showRuleCodes = auth()->user()?->isAdmin() ?? false;
    @endphp

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('assessments.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 font-medium text-ink-soft hover:text-ink"><flux:icon.arrow-left variant="micro" class="size-4" aria-hidden="true" />{{ __('All results') }}</a>
        <flux:button icon="printer" size="sm" onclick="window.print()">{{ __('Print summary') }}</flux:button>
    </div>

    {{-- The official result --}}
    <section x-data="tilt(3)" aria-labelledby="official-result" class="c-tilt overflow-hidden rounded-[2rem] bg-screen-soft">
        <div class="px-5 pt-6 sm:px-10 sm:pt-9">
            <h1 id="official-result" class="text-3xl text-ink sm:text-4xl">{{ __('Screening result') }}</h1>
            <p class="mt-2 text-ink-soft">{{ __(':name, :age months, completed :date.', ['name' => $assessment->child->display_name, 'age' => $assessment->child_age_months, 'date' => $assessment->completed_at?->translatedFormat('j M Y')]) }}</p>
            <ul class="mt-3 flex flex-wrap gap-1.5">
                <li><x-meta>M-CHAT-R/F</x-meta></li>
                <li><x-meta>{{ $assessment->questionnaireLanguage() === 'en' ? __('English') : __('Bahasa Melayu') }}</x-meta></li>
                <li><x-meta>{{ $snapshot['instrument']['version_label'] }}</x-meta></li>
            </ul>
        </div>

        {{-- Meaning first: what the result says and what to do, before any number. --}}
        <div class="mx-2 mt-6 rounded-[1.6rem] bg-surface p-5 sm:mx-3 sm:p-8">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                @if ($assessment->risk_level)
                    <x-status :risk="$assessment->risk_level" class="text-lg" />
                @endif
                @if ($followup)
                    <x-status :tone="$followup->outcome->isReferral() ? 'high' : 'low'" :label="$followup->outcome->label()" />
                @endif
            </div>
            <h2 class="mt-3 font-display text-2xl text-ink sm:text-3xl">{{ $finalOutcome?->label() }}</h2>
            <p class="mt-1 text-sm font-medium text-ink-muted">{{ __('What this result means') }}</p>
            <p class="mt-2 max-w-prose text-lg leading-relaxed text-ink">{{ $finalOutcome?->plainExplanation() }}</p>
        </div>

        {{-- Then the official score, smaller and with its context. --}}
        <div class="grid gap-6 px-5 py-6 sm:grid-cols-[auto_1fr] sm:items-center sm:px-10 sm:py-8">
            <div class="flex items-baseline gap-3 sm:block sm:border-e sm:border-screen/30 sm:pe-8 sm:text-center">
                <div class="font-display text-5xl leading-none text-ink tabular-nums">{{ $score }}<span class="text-xl text-ink-muted">/20</span></div>
                <div class="text-sm text-ink-muted sm:mt-2">{{ __('M-CHAT-R total score') }}</div>
            </div>

            <div class="min-w-0 space-y-4">
                {{-- Score gauge with the published bands (0 to 2, 3 to 7, 8 to 20) --}}
                <x-score-gauge :score="$score" />

                <div>
                    <h2 class="text-sm font-medium text-ink">{{ __('Questions with an at-risk answer') }}</h2>
                    @if ($snapshot['failed_items'] === [])
                        <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('none') }}</p>
                    @else
                        <ul class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($snapshot['failed_items'] as $item)
                                <li><x-meta>{{ __('Question :n', ['n' => $item]) }}</x-meta></li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <p class="flex items-center gap-2 text-sm text-ink-muted">
                    <flux:icon.clipboard-document-check variant="micro" class="size-4" aria-hidden="true" />
                    {{ __('Source: Official M-CHAT-R/F scoring, :instrument (:version)', ['instrument' => $snapshot['instrument']['name'], 'version' => $snapshot['instrument']['version_label']]) }}
                </p>
            </div>
        </div>

        @if ($followup)
            <div class="border-t border-screen/30 px-5 py-5 sm:px-10">
                <h2 class="font-medium text-ink">{{ __('M-CHAT-R/F Follow-Up interview') }}</h2>
                <p class="mt-1 text-[0.9375rem] text-ink-soft">
                    {{ __('Interview on :date:interviewer. Items still failed: :count.', ['date' => $followup->interviewed_on->translatedFormat('j M Y'), 'interviewer' => $followup->interviewer_name ? ' '.__('by :name', ['name' => $followup->interviewer_name]) : '', 'count' => $followup->fail_count]) }}
                </p>
                <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
                    @foreach ($followup->itemResults->sortBy('checklistItem.item_number') as $itemResult)
                        <li><x-status :tone="$itemResult->result === \App\Enums\FollowupItemResult::Fail ? 'high' : 'low'" :label="__('Item :n', ['n' => $itemResult->checklistItem->item_number]).': '.$itemResult->result->label()" class="text-sm" /></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <x-screening-disclaimer />

    {{-- The next step --}}
    @if ($canRecordFollowup)
        <section aria-labelledby="next-heading" class="grid items-center gap-5 rounded-[1.5rem] border-2 border-primary bg-surface p-5 sm:grid-cols-[auto_1fr_auto] sm:p-6 print:hidden">
            <span class="flex size-16 items-center justify-center rounded-2xl bg-watch-soft"><x-illustration name="clipboard-check" class="size-10" /></span>
            <div class="min-w-0">
                <h2 id="next-heading" class="text-xl text-ink">{{ __('Next step: M-CHAT-R/F Follow-Up interview') }}</h2>
                <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('A trained professional conducts the Follow-Up interview about the :count item(s) your child did not pass. Once it has been done, record the PASS/FAIL results here to complete the screening.', ['count' => count($snapshot['failed_items'])]) }}</p>
            </div>
            <flux:button :href="route('assessments.followup', $assessment)" variant="primary" icon="pencil-square" wire:navigate>{{ __('Record Follow-Up results') }}</flux:button>
        </section>
    @endif

    {{-- Guidance --}}
    <section aria-labelledby="guidance">
        <h2 id="guidance" class="text-xl text-ink">{{ __('Guidance and next steps') }}</h2>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Cognitia guidance, based on the official result above') }}</p>

        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="c-card p-5 sm:p-6">
                <h3 class="font-display text-lg text-ink">{{ $recommendation['title'] }}</h3>
                <p class="mt-2 text-[0.9375rem] leading-relaxed text-ink-soft">{{ $recommendation['recommendation_text'] }}</p>

                <div class="mt-5 border-t border-line pt-4">
                    <p class="text-sm text-ink-muted">{{ __('Follow-up status') }}</p>
                    <p class="mt-1 font-medium"><x-status :tone="$statusTone($followupStatus['tone'])" :label="$followupStatus['label']" /></p>
                    <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ str_replace(' · ', ', ', $followupStatus['description']) }}</p>
                    @if ($followupStatus['type'] && ! $followupStatus['appointment'])
                        <flux:button class="mt-3 print:hidden" size="sm" icon="plus" :href="route('appointments.index', ['type' => $followupStatus['type']->value, 'assessment' => $assessment->id])" wire:navigate>
                            {{ __('Record the :type appointment', ['type' => mb_strtolower($followupStatus['type']->label())]) }}
                        </flux:button>
                    @endif
                </div>
            </div>

            <x-referral-guidance :urgent="$finalOutcome !== null && ($finalOutcome->isReferral() || $finalOutcome === \App\Enums\ScreeningOutcome::FollowupRequired)" class="print:hidden" />
        </div>
    </section>

    {{-- At a glance --}}
    <section aria-label="{{ __('Summary') }}" class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl bg-surface-muted p-4">
            <p class="text-sm text-ink-muted">{{ __('Respondent') }}</p>
            <p class="mt-1 font-medium text-ink">{{ $assessment->completedBy?->name ?? __('Former account') }}</p>
            <x-source-badge role="parent" class="mt-1 text-sm text-ink-muted" />
        </div>
        <div class="rounded-2xl bg-surface-muted p-4">
            <p class="text-sm text-ink-muted">{{ __('Follow-Up status') }}</p>
            <p class="mt-1 font-medium text-ink">
                @if ($followup)
                    {{ __('Recorded :date', ['date' => $followup->interviewed_on->translatedFormat('j M Y')]) }}
                @elseif ($assessment->outcome === \App\Enums\ScreeningOutcome::FollowupRequired)
                    {{ __('Awaiting Follow-Up') }}
                @else
                    {{ __('Not required') }}
                @endif
            </p>
            <p class="text-sm text-ink-muted">{{ $finalOutcome?->label() }}</p>
        </div>
        <div class="rounded-2xl bg-surface-muted p-4">
            <p class="text-sm text-ink-muted">{{ __('Compared with previous') }}</p>
            @if ($previous)
                @php($difference = $score - (int) $previous->total_score)
                <p class="mt-1 flex items-center gap-1.5 font-medium text-ink">
                    <flux:icon :name="$difference === 0 ? 'minus' : ($difference > 0 ? 'arrow-trending-up' : 'arrow-trending-down')" variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
                    {{ $difference === 0 ? __('Same score') : ($difference > 0 ? __(':n higher', ['n' => $difference]) : __(':n lower', ['n' => abs($difference)])) }}
                </p>
                <a href="{{ route('assessments.show', $previous) }}" wire:navigate class="text-sm text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Previous: :score/20 on :date', ['score' => $previous->total_score, 'date' => $previous->completed_at?->translatedFormat('j M Y')]) }}</a>
            @else
                <p class="mt-1 font-medium text-ink">{{ __('First screening') }}</p>
            @endif
        </div>
    </section>

    {{-- Observations around this screening --}}
    <section aria-labelledby="observations-heading">
        <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
            <h2 id="observations-heading" class="text-xl text-ink">{{ __('Observations from the :days days before this screening', ['days' => $observationWindowDays]) }}</h2>
            <a href="{{ route('observations.index') }}" wire:navigate class="inline-flex min-h-11 items-center font-medium text-ink underline underline-offset-4 hover:decoration-transparent print:hidden">{{ __('All observations') }}</a>
        </div>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Supplementary context only. Observations are not part of the M-CHAT-R and were not used in the score.') }}</p>

        <ul class="c-ruled mt-3">
            @forelse ($relatedObservations as $report)
                <li wire:key="related-{{ $report->id }}">
                    <a href="{{ route('observations.show', $report) }}" wire:navigate class="group -mx-2 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-xl px-2 py-3.5 transition-colors hover:bg-surface-muted">
                        <x-source-badge :role="$report->observer_role" />
                        <span class="font-medium text-ink">{{ $report->observer_name }}</span>
                        <span class="text-sm text-ink-muted">{{ $report->environment->label() }}, {{ $report->observed_on->translatedFormat('j M Y') }}</span>
                        <flux:icon.chevron-right variant="mini" class="ms-auto size-5 text-ink-muted" aria-hidden="true" />
                    </a>
                </li>
            @empty
                <li class="py-3 text-ink-muted">{{ __('No observations were recorded in this period.') }}</li>
            @endforelse
        </ul>
    </section>

    {{-- Details, on request --}}
    <section aria-label="{{ __('More details') }}" class="space-y-3">
        <x-help :title="__('Your answers')" icon="queue-list" tone="screening">
            <ol class="divide-y divide-line">
                @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                    <li wire:key="response-{{ $response->id }}" class="flex gap-3 py-3">
                        <span class="w-6 shrink-0 font-display text-screen-ink tabular-nums">{{ $response->checklistItem->item_number }}</span>
                        <span class="min-w-0 flex-1">{{ $response->checklistItem->question_text }}</span>
                        <span class="flex shrink-0 flex-col items-end gap-1">
                            <x-meta>{{ $response->labelIn($assessment->questionnaireLanguage()) }}</x-meta>
                            @if ($response->is_risk)
                                <x-status tone="med" :label="__('At risk (1)')" class="text-sm" />
                            @endif
                        </span>
                    </li>
                @endforeach
            </ol>
        </x-help>

        <x-help :title="__('How this result was produced')" icon="cog-6-tooth" tone="paper">
            <ol class="space-y-5">
                <li>
                    <p class="font-medium text-ink">{{ __('Official item scoring') }}</p>
                    <p class="mt-0.5">{{ __('Each answer that indicates risk scores 1 point (for most items “Tidak”; for items 2, 5 and 12 “Ya”). Total = :score.', ['score' => $assessment->total_score]) }}</p>
                </li>
                <li>
                    <p class="font-medium text-ink">{{ __('Facts given to the inference engine') }}</p>
                    <p class="mt-0.5">{{ __('Total score = :score; child age = :age months', ['score' => $assessment->total_score, 'age' => $assessment->child_age_months]) }}</p>
                </li>
                <li>
                    <p class="font-medium text-ink">{{ __('Rules that applied') }}</p>
                    <ul class="mt-2 space-y-3">
                        @foreach (array_merge($snapshot['fired_rules'], $followup ? $followup->result_snapshot['fired_rules'] : []) as $rule)
                            <li class="rounded-xl bg-surface-muted p-3">
                                <p class="font-medium text-ink">{{ $rule['name'] }}</p>
                                <p class="mt-1">{{ $rule['explanation'] }}</p>
                                @if ($showRuleCodes)
                                    <p class="mt-2 text-sm"><x-meta>{{ $rule['code'] }}</x-meta> <code class="font-mono text-xs">{{ $rule['statement'] }}</code></p>
                                @endif
                                @if ($rule['source_reference'])
                                    <p class="mt-1 text-sm text-ink-muted">{{ __('Source: :source', ['source' => $rule['source_reference']]) }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ol>
            <p class="border-t border-line pt-3 text-sm text-ink-muted">
                {{ __('Knowledge base used: :instrument (:instrumentVersion); rule set :ruleSet (:ruleSetVersion); :algorithm. This result is stored exactly as generated and is not affected by later changes to the knowledge base.', [
                    'instrument' => $snapshot['instrument']['name'],
                    'instrumentVersion' => $snapshot['instrument']['version_label'],
                    'ruleSet' => $snapshot['rule_set']['name'],
                    'ruleSetVersion' => $snapshot['rule_set']['version_label'],
                    'algorithm' => $assessment->scoring_algorithm_version ?? __('original scoring procedure'),
                ]) }}
            </p>
        </x-help>
    </section>

    <p class="text-center text-xs text-ink-muted">{{ $snapshot['instrument']['copyright_notice'] }}</p>
</div>
