<div class="mx-auto w-full max-w-4xl space-y-10">
    @php
        $snapshot = $assessment->result_snapshot;
        $aq = $snapshot['aq'];
        $score = (int) $aq['total_score'];
        $max = (int) $aq['max_score'];
        $cutOff = (int) $aq['cut_off'];
        $reached = (bool) $aq['at_or_above_cut_off'];
        $percent = fn (int $value): float => round(min(max($value, 0), $max) / max($max, 1) * 100, 2);
    @endphp

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('assessments.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 font-medium text-ink-soft hover:text-ink"><flux:icon.arrow-left variant="micro" class="size-4" aria-hidden="true" />{{ __('All results') }}</a>
        <flux:button icon="printer" size="sm" onclick="window.print()">{{ __('Print summary') }}</flux:button>
    </div>

    {{-- The result --}}
    <section aria-labelledby="official-result" class="overflow-hidden rounded-[2rem] bg-child-soft">
        <div class="px-5 pt-6 sm:px-10 sm:pt-9">
            <h1 id="official-result" class="text-3xl text-ink sm:text-4xl">{{ __('Screening result') }}</h1>
            <p class="mt-2 text-ink-soft">{{ __(':name, :age months, completed :date.', ['name' => $assessment->child->display_name, 'age' => $assessment->child_age_months, 'date' => $assessment->completed_at?->translatedFormat('j M Y')]) }}</p>
            <ul class="mt-3 flex flex-wrap gap-1.5">
                <li><x-meta>AQ-Child</x-meta></li>
                <li><x-meta>{{ $assessment->instrumentVersion->languageName() }}</x-meta></li>
                <li><x-meta>{{ $snapshot['instrument']['version_label'] }}</x-meta></li>
            </ul>
        </div>

        {{-- Meaning first, then the number. --}}
        <div class="mx-2 mt-6 rounded-[1.6rem] bg-surface p-5 sm:mx-3 sm:p-8">
            <x-assessment-status :assessment="$assessment" class="text-lg" />
            <h2 class="mt-3 font-display text-2xl text-ink sm:text-3xl">{{ $reached ? __('The score reached the AQ-Child cut-off') : __('The score is below the AQ-Child cut-off') }}</h2>
            <p class="mt-1 text-sm font-medium text-ink-muted">{{ __('What this result means') }}</p>
            @if ($reached)
                <p class="mt-2 max-w-prose text-lg leading-relaxed text-ink">{{ __('The total score is at or above :cutOff, the cut-off reported in the Malay validation study of this 41-item questionnaire. In that study, 95% of children with an autism diagnosis scored at or above the cut-off, compared with 1.5% of other children. This is not a diagnosis: only an assessment by a qualified professional can tell whether a child is autistic. Please share this result with a doctor.', ['cutOff' => $cutOff]) }}</p>
            @else
                <p class="mt-2 max-w-prose text-lg leading-relaxed text-ink">{{ __('The total score is below :cutOff, the cut-off reported in the Malay validation study of this 41-item questionnaire. A score below the cut-off does not rule out autism or other developmental differences. If you, a teacher or anyone else is still concerned, please talk to a qualified professional.', ['cutOff' => $cutOff]) }}</p>
            @endif
        </div>

        <div class="grid gap-6 px-5 py-6 sm:grid-cols-[auto_1fr] sm:items-center sm:px-10 sm:py-8">
            <div class="flex items-baseline gap-3 sm:block sm:border-e sm:border-child/40 sm:pe-8 sm:text-center">
                <div class="font-display text-5xl leading-none text-ink tabular-nums">{{ $score }}<span class="text-xl text-ink-muted">/{{ $max }}</span></div>
                <div class="text-sm text-ink-muted sm:mt-2">{{ __('AQ-Child total score') }}</div>
            </div>

            <div class="min-w-0 space-y-4">
                {{-- The score on the 0 to max range, with the cut-off marked. --}}
                <div role="img" aria-label="{{ __('Score :score out of :max; the cut-off is :cutOff.', ['score' => $score, 'max' => $max, 'cutOff' => $cutOff]) }}">
                    <div class="relative h-3 rounded-full bg-surface">
                        <span class="absolute inset-y-0 start-0 rounded-full bg-child" style="width: {{ $percent($score) }}%"></span>
                        <span class="absolute -top-1.5 -bottom-1.5 w-0.5 rounded-full bg-primary" style="left: {{ $percent($cutOff) }}%"></span>
                    </div>
                    <div class="relative mt-2 h-5 text-xs text-ink-muted tabular-nums" aria-hidden="true">
                        <span class="absolute start-0">0</span>
                        <span class="absolute -translate-x-1/2 font-medium text-ink" style="left: {{ $percent($cutOff) }}%">{{ __('Cut-off :n', ['n' => $cutOff]) }}</span>
                        <span class="absolute end-0">{{ $max }}</span>
                    </div>
                </div>
                <p class="flex items-center gap-2 text-sm text-ink-muted">
                    <flux:icon.clipboard-document-check variant="micro" class="size-4" aria-hidden="true" />
                    {{ __('Source: :source', ['source' => $aq['cut_off_source'] ?? $snapshot['instrument']['name']]) }}
                </p>
            </div>
        </div>
    </section>

    <x-screening-disclaimer />

    <section aria-labelledby="guidance">
        <h2 id="guidance" class="text-xl text-ink">{{ __('Guidance and next steps') }}</h2>
        <div class="mt-4">
            <x-referral-guidance :urgent="$reached" class="print:hidden" />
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
            <p class="text-sm text-ink-muted">{{ __('Questionnaire') }}</p>
            <p class="mt-1 font-medium text-ink">AQ-Child, {{ __('Bahasa Melayu') }}</p>
            <p class="text-sm text-ink-muted">{{ trans_choice(':count question|:count questions', $assessment->responses->count()) }}</p>
        </div>
        <div class="rounded-2xl bg-surface-muted p-4">
            <p class="text-sm text-ink-muted">{{ __('Compared with previous') }}</p>
            @if ($previous)
                @php
                    $difference = $score - (int) $previous->total_score;
                @endphp
                <p class="mt-1 flex items-center gap-1.5 font-medium text-ink">
                    <flux:icon :name="$difference === 0 ? 'minus' : ($difference > 0 ? 'arrow-trending-up' : 'arrow-trending-down')" variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
                    {{ $difference === 0 ? __('Same score') : ($difference > 0 ? __(':n higher', ['n' => $difference]) : __(':n lower', ['n' => abs($difference)])) }}
                </p>
                <a href="{{ route('assessments.show', $previous) }}" wire:navigate class="text-sm text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Previous: :score/:max on :date', ['score' => $previous->total_score, 'max' => $previous->maxScore(), 'date' => $previous->completed_at?->translatedFormat('j M Y')]) }}</a>
            @else
                <p class="mt-1 font-medium text-ink">{{ __('First AQ-Child screening') }}</p>
            @endif
        </div>
    </section>

    {{-- Observations around this screening --}}
    <section aria-labelledby="observations-heading">
        <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
            <h2 id="observations-heading" class="text-xl text-ink">{{ __('Observations from the :days days before this screening', ['days' => $observationWindowDays]) }}</h2>
            <a href="{{ route('observations.index') }}" wire:navigate class="inline-flex min-h-11 items-center font-medium text-ink underline underline-offset-4 hover:decoration-transparent print:hidden">{{ __('All observations') }}</a>
        </div>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Supplementary context only. Observations are not part of the AQ-Child and were not used in the score.') }}</p>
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
            <ol class="divide-y divide-line" lang="ms">
                @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                    <li wire:key="response-{{ $response->id }}" class="flex gap-3 py-3">
                        <span class="w-6 shrink-0 font-display text-child-ink tabular-nums">{{ $response->checklistItem->item_number }}</span>
                        <span class="min-w-0 flex-1">{{ $response->checklistItem->question_text }}</span>
                        <x-meta class="shrink-0">{{ $response->labelIn('ms') }}</x-meta>
                    </li>
                @endforeach
            </ol>
        </x-help>

        <x-help :title="__('How this result was produced')" icon="cog-6-tooth" tone="paper">
            <ol class="space-y-5">
                <li>
                    <p class="font-medium text-ink">{{ __('Item scoring') }}</p>
                    <p class="mt-0.5">{{ __('Each answer scores 0 to 3 according to the instrument\'s scoring key. The total is the sum of all :count items, from 0 to :max. Total = :score.', ['count' => $assessment->responses->count(), 'max' => $max, 'score' => $score]) }}</p>
                </li>
                <li>
                    <p class="font-medium text-ink">{{ __('Cut-off') }}</p>
                    <p class="mt-0.5">{{ __('A total of :cutOff or more is reported as reaching the cut-off (:source). The score is not combined with any M-CHAT-R result or observation.', ['cutOff' => $cutOff, 'source' => $aq['cut_off_source'] ?? '']) }}</p>
                </li>
            </ol>
            <p class="border-t border-line pt-3 text-sm text-ink-muted">
                {{ __('Knowledge base used: :instrument (:version); :algorithm. This result is stored exactly as generated and is not affected by later changes to the knowledge base.', [
                    'instrument' => $snapshot['instrument']['name'],
                    'version' => $snapshot['instrument']['version_label'],
                    'algorithm' => $assessment->scoring_algorithm_version,
                ]) }}
            </p>
        </x-help>
    </section>

    <p class="text-center text-xs text-ink-muted">{{ $snapshot['instrument']['copyright_notice'] }}</p>
</div>
