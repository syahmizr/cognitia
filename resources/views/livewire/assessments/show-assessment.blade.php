<div class="mx-auto w-full max-w-4xl animate-enter">
    @php
        $snapshot = $assessment->result_snapshot;
        $finalOutcome = $assessment->finalOutcome();
        $score = (int) $assessment->total_score;
        $recommendation = $followup ? $followup->result_snapshot['recommendation'] : $snapshot['recommendation'];
        $edge = match (true) {
            $finalOutcome?->isReferral() === true => 'before:bg-danger',
            $finalOutcome === \App\Enums\ScreeningOutcome::FollowupRequired => 'before:bg-warning',
            default => 'before:bg-success',
        };
    @endphp

    <x-page-header :eyebrow="$snapshot['instrument']['name'].' · '.$snapshot['instrument']['version_label']" :heading="__('Screening result')"
        :subheading="__(':name · :age months · completed :date', ['name' => $assessment->child->display_name, 'age' => $assessment->child_age_months, 'date' => $assessment->completed_at?->format('j M Y, g:i a')])">
        <x-slot:actions>
            <flux:button :href="route('assessments.index')" icon="arrow-left" variant="ghost" class="print:hidden" wire:navigate>{{ __('All results') }}</flux:button>
            <flux:button icon="printer" onclick="window.print()" class="print:hidden">{{ __('Print summary') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    {{-- ─── Official instrument result ─── --}}
    <section aria-labelledby="official-result" class="c-card relative overflow-hidden before:absolute before:inset-y-0 before:start-0 before:w-1 {{ $edge }}">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-6 py-3">
            <h2 id="official-result" class="flex items-center gap-2 text-sm font-semibold text-ink"><flux:icon.clipboard-document-check variant="mini" class="text-accent-content" />{{ __('Official M-CHAT-R result') }}</h2>
            <span class="text-xs text-ink-muted">{{ __('Source: M-CHAT-R/F scoring algorithm') }}</span>
        </div>

        <div class="grid gap-6 p-6 sm:grid-cols-[auto_1fr] sm:items-center">
            <div class="text-center sm:pe-4">
                <div class="font-display text-6xl font-semibold leading-none tracking-tight text-ink">{{ $score }}<span class="text-2xl font-normal text-ink-muted">/20</span></div>
                <div class="mt-2 text-xs text-ink-muted">{{ __('M-CHAT-R total score') }}</div>
            </div>

            <div class="min-w-0 space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($assessment->risk_level)
                        <flux:badge :color="$assessment->risk_level->color()" :icon="$assessment->risk_level->icon()">{{ $assessment->risk_level->label() }}</flux:badge>
                    @endif
                    @if ($followup)
                        <flux:badge :color="$followup->outcome->isReferral() ? 'red' : 'green'" :icon="$followup->outcome->isReferral() ? 'exclamation-circle' : 'check-circle'">{{ $followup->outcome->label() }}</flux:badge>
                    @endif
                    <span class="text-sm text-ink-soft">{{ $finalOutcome?->label() }}</span>
                </div>

                {{-- Score gauge with the published bands (0–2, 3–7, 8–20) --}}
                <div role="img" aria-label="{{ __('Score :score on a scale of 0 to 20. Low risk 0 to 2, medium risk 3 to 7, high risk 8 to 20.', ['score' => $score]) }}">
                    <div class="relative flex h-2.5 gap-0.5 overflow-visible">
                        <div class="h-full rounded-s-full bg-success/70" style="width: {{ 3 / 21 * 100 }}%"></div>
                        <div class="h-full bg-warning/70" style="width: {{ 5 / 21 * 100 }}%"></div>
                        <div class="h-full rounded-e-full bg-danger/60" style="width: {{ 13 / 21 * 100 }}%"></div>
                        <span class="absolute top-1/2 size-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-[3px] border-surface bg-ink shadow" style="left: {{ round(($score + 0.5) / 21 * 100, 2) }}%"></span>
                    </div>
                    <div class="mt-1.5 grid text-[11px] text-ink-muted" style="grid-template-columns: 3fr 5fr 13fr">
                        <span>{{ __('Low 0–2') }}</span><span>{{ __('Medium 3–7') }}</span><span>{{ __('High 8–20') }}</span>
                    </div>
                </div>

                <div class="text-sm text-ink-soft">
                    <span class="font-medium text-ink">{{ __('Items with an at-risk answer:') }}</span>
                    @if ($snapshot['failed_items'] === [])
                        {{ __('none') }}
                    @else
                        <span class="ms-1 inline-flex flex-wrap gap-1 align-middle">
                            @foreach ($snapshot['failed_items'] as $item)
                                <span class="rounded-md bg-surface-sunken px-1.5 py-0.5 text-xs font-semibold text-ink">{{ $item }}</span>
                            @endforeach
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @if ($followup)
            <div class="border-t border-line bg-surface-muted px-6 py-4">
                <div class="text-sm font-medium text-ink">{{ __('M-CHAT-R/F Follow-Up interview') }}</div>
                <p class="mt-1 text-sm text-ink-muted">
                    {{ __('Interview on :date:interviewer. Items still failed: :count.', ['date' => $followup->interviewed_on->format('j M Y'), 'interviewer' => $followup->interviewer_name ? ' '.__('by :name', ['name' => $followup->interviewer_name]) : '', 'count' => $followup->fail_count]) }}
                </p>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach ($followup->itemResults->sortBy('checklistItem.item_number') as $itemResult)
                        <flux:badge size="sm" :color="$itemResult->result === \App\Enums\FollowupItemResult::Fail ? 'red' : 'green'">
                            {{ __('Item :n', ['n' => $itemResult->checklistItem->item_number]) }}: {{ $itemResult->result->label() }}
                        </flux:badge>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    @if ($canRecordFollowup)
        <div class="c-card mt-4 flex flex-wrap items-center gap-4 p-5 print:hidden">
            <x-notice-icon tone="amber" icon="clipboard-document-list" size="lg" />
            <div class="min-w-0 flex-1">
                <h3 class="font-display font-semibold text-ink">{{ __('Next step: M-CHAT-R/F Follow-Up interview') }}</h3>
                <p class="mt-1 text-sm text-ink-muted">{{ __('A trained professional conducts the Follow-Up interview about the :count item(s) your child did not pass. Once it has been done, record the PASS/FAIL results here to complete the screening.', ['count' => count($snapshot['failed_items'])]) }}</p>
            </div>
            <flux:button :href="route('assessments.followup', $assessment)" variant="primary" icon="pencil-square" wire:navigate>{{ __('Record Follow-Up results') }}</flux:button>
        </div>
    @endif

    {{-- ─── Cognitia guidance ─── --}}
    <section aria-labelledby="guidance" class="mt-8">
        <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="guidance" class="font-display text-lg font-semibold text-ink">{{ __('Guidance and next steps') }}</h2>
            <span class="text-xs text-ink-muted">{{ __('Cognitia guidance, based on the official result above') }}</span>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="c-card p-5 sm:p-6">
                <h3 class="font-display text-base font-semibold text-ink">{{ $recommendation['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $recommendation['recommendation_text'] }}</p>

                <div class="mt-5 rounded-xl bg-surface-muted p-4">
                    <div class="text-sm font-semibold text-ink">{{ __('What this result means') }}</div>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">{{ $finalOutcome?->plainExplanation() }}</p>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-line pt-4">
                    <span class="c-eyebrow">{{ __('Follow-up status') }}</span>
                    <flux:badge size="sm" :color="$followupStatus['tone']">{{ $followupStatus['label'] }}</flux:badge>
                </div>
                <p class="mt-1.5 text-sm text-ink-muted">{{ $followupStatus['description'] }}</p>
                @if ($followupStatus['type'] && ! $followupStatus['appointment'])
                    <flux:button class="mt-3 print:hidden" size="sm" icon="plus" :href="route('appointments.index', ['type' => $followupStatus['type']->value, 'assessment' => $assessment->id])" wire:navigate>
                        {{ __('Record the :type appointment', ['type' => mb_strtolower($followupStatus['type']->label())]) }}
                    </flux:button>
                @endif
            </div>

            <x-referral-guidance :urgent="$finalOutcome !== null && ($finalOutcome->isReferral() || $finalOutcome === \App\Enums\ScreeningOutcome::FollowupRequired)" class="print:hidden" />
        </div>
    </section>

    <x-screening-disclaimer class="mt-4" />

    {{-- ─── Summary ─── --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Respondent') }}</div>
            <div class="mt-2 font-medium text-ink">{{ $assessment->completedBy?->name ?? __('Former account') }}</div>
            <div class="text-sm text-ink-muted">{{ __('Parent') }}</div>
        </div>
        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Follow-Up status') }}</div>
            <div class="mt-2 font-medium text-ink">
                @if ($followup)
                    {{ __('Recorded :date', ['date' => $followup->interviewed_on->format('j M Y')]) }}
                @elseif ($assessment->outcome === \App\Enums\ScreeningOutcome::FollowupRequired)
                    {{ __('Awaiting Follow-Up') }}
                @else
                    {{ __('Not required') }}
                @endif
            </div>
            <div class="text-sm text-ink-muted">{{ $finalOutcome?->label() }}</div>
        </div>
        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Compared with previous') }}</div>
            @if ($previous)
                @php($difference = $score - (int) $previous->total_score)
                <div class="mt-2 flex items-center gap-1.5 font-medium text-ink">
                    <flux:icon :name="$difference === 0 ? 'minus' : ($difference > 0 ? 'arrow-trending-up' : 'arrow-trending-down')" variant="mini" class="text-ink-muted" />
                    {{ $difference === 0 ? __('Same score') : ($difference > 0 ? __(':n higher', ['n' => $difference]) : __(':n lower', ['n' => abs($difference)])) }}
                </div>
                <a href="{{ route('assessments.show', $previous) }}" wire:navigate class="text-sm text-accent-content hover:underline">{{ __('Previous: :score/20 on :date', ['score' => $previous->total_score, 'date' => $previous->completed_at?->format('j M Y')]) }}</a>
            @else
                <div class="mt-2 font-medium text-ink">{{ __('First screening') }}</div>
            @endif
        </div>
    </section>

    {{-- ─── Reasoning ─── --}}
    <section class="mt-10">
        <h2 class="mb-3 font-display text-lg font-semibold text-ink">{{ __('How this result was produced') }}</h2>
        <div class="c-card space-y-6 p-6">
            <ol class="space-y-6">
                @foreach ([
                    [__('1. Official item scoring'), __('Each answer that indicates risk scores 1 point (for most items “Tidak”; for items 2, 5 and 12 “Ya”). Total = :score.', ['score' => $assessment->total_score])],
                    [__('2. Facts given to the inference engine'), __('Total score = :score · Child age = :age months', ['score' => $assessment->total_score, 'age' => $assessment->child_age_months])],
                ] as [$title, $text])
                    <li class="flex gap-4">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-sm font-semibold text-accent-content">{{ $loop->iteration }}</span>
                        <div>
                            <p class="font-medium text-ink">{{ \Illuminate\Support\Str::after($title, '. ') }}</p>
                            <p class="mt-0.5 text-sm text-ink-muted">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
                <li class="flex gap-4">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-sm font-semibold text-accent-content">3</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-ink">{{ __('Rules fired') }}</p>
                        <div class="mt-2 space-y-2">
                            @foreach (array_merge($snapshot['fired_rules'], $followup ? $followup->result_snapshot['fired_rules'] : []) as $rule)
                                <div class="rounded-xl border border-line bg-surface-muted p-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <flux:badge size="sm" color="teal">{{ $rule['code'] }}</flux:badge>
                                        <span class="text-sm font-medium text-ink">{{ $rule['name'] }}</span>
                                    </div>
                                    <code class="mt-2 block rounded-lg bg-surface px-3 py-2 font-mono text-xs text-ink-soft">{{ $rule['statement'] }}</code>
                                    <p class="mt-2 text-sm text-ink-soft">{{ $rule['explanation'] }}</p>
                                    @if ($rule['source_reference'])
                                        <p class="mt-1 text-xs text-ink-muted">{{ __('Source: :source', ['source' => $rule['source_reference']]) }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </li>
            </ol>

            <p class="border-t border-line pt-4 text-xs leading-relaxed text-ink-muted">
                {{ __('Knowledge base used: :instrument (:instrumentVersion); rule set :ruleSet (:ruleSetVersion); :algorithm. This result is stored exactly as generated and is not affected by later changes to the knowledge base.', [
                    'instrument' => $snapshot['instrument']['name'],
                    'instrumentVersion' => $snapshot['instrument']['version_label'],
                    'ruleSet' => $snapshot['rule_set']['name'],
                    'ruleSetVersion' => $snapshot['rule_set']['version_label'],
                    'algorithm' => $assessment->scoring_algorithm_version ?? __('original scoring procedure'),
                ]) }}
            </p>
        </div>
    </section>

    {{-- ─── Observations ─── --}}
    <section class="mt-10">
        <div class="mb-2 flex flex-wrap items-end justify-between gap-2">
            <h2 class="font-display text-lg font-semibold text-ink">{{ __('Observations from the :days days before this screening', ['days' => $observationWindowDays]) }}</h2>
            <flux:link :href="route('observations.index')" wire:navigate class="text-sm print:hidden">{{ __('All observations') }}</flux:link>
        </div>
        <p class="mb-3 text-sm text-ink-muted">{{ __('Supplementary context only. Observations are not part of the M-CHAT-R and were not used in the score.') }}</p>

        <div class="space-y-2">
            @forelse ($relatedObservations as $report)
                <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="related-{{ $report->id }}" class="c-card-link flex flex-wrap items-center gap-3 p-4 text-sm">
                    <x-source-badge :role="$report->observer_role" />
                    <span class="font-medium text-ink">{{ $report->observer_name }}</span>
                    <span class="text-ink-muted">· {{ $report->environment->label() }} · {{ $report->observed_on->format('j M Y') }}</span>
                    <flux:icon.chevron-right variant="mini" class="ms-auto text-ink-muted" />
                </a>
            @empty
                <p class="text-sm text-ink-muted">{{ __('No observations were recorded in this period.') }}</p>
            @endforelse
        </div>
    </section>

    {{-- ─── Answers ─── --}}
    <section class="mt-10">
        <h2 class="mb-3 font-display text-lg font-semibold text-ink">{{ __('Answers') }}</h2>
        <div class="c-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-line bg-surface-muted text-left text-xs uppercase tracking-wide text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3">#</th>
                        <th scope="col" class="px-4 py-3">{{ __('Question') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('Answer') }}</th>
                        <th scope="col" class="px-4 py-3">{{ __('Scored') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                        <tr wire:key="response-{{ $response->id }}">
                            <td class="px-4 py-3 align-top font-semibold text-ink-muted">{{ $response->checklistItem->item_number }}</td>
                            <td class="max-w-md px-4 py-3 align-top leading-relaxed text-ink-soft">{{ $response->checklistItem->question_text }}</td>
                            <td class="px-4 py-3 align-top font-medium text-ink">{{ $response->answer->label() }}</td>
                            <td class="px-4 py-3 align-top">
                                @if ($response->is_risk)
                                    <flux:badge size="sm" color="amber" icon="exclamation-circle">{{ __('At risk (1)') }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="zinc">0</flux:badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <p class="mt-6 text-center text-xs text-ink-muted">{{ $snapshot['instrument']['copyright_notice'] }}</p>
</div>
