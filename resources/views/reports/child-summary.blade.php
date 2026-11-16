<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ __('Cognitia report: :name', ['name' => $child->display_name]) }}</title>
    <style>
        @page { margin: 28mm 16mm 22mm 16mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5pt; color: #1f2937; line-height: 1.45; }
        header { position: fixed; top: -20mm; left: 0; right: 0; height: 14mm; border-bottom: 1px solid #0f766e; }
        header .brand { font-size: 13pt; font-weight: bold; color: #0f766e; }
        header .meta { font-size: 8pt; color: #6b7280; }
        footer { position: fixed; bottom: -15mm; left: 0; right: 0; height: 10mm; font-size: 7.5pt; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 2mm; }
        footer .page:after { content: counter(page); }
        h1 { font-size: 15pt; margin: 0 0 2mm; color: #111827; }
        h2 { font-size: 11.5pt; margin: 7mm 0 2.5mm; padding-bottom: 1mm; border-bottom: 1px solid #d1d5db; color: #0f766e; }
        h3 { font-size: 10pt; margin: 4mm 0 1.5mm; color: #111827; }
        p { margin: 0 0 2mm; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 3mm; }
        th, td { text-align: left; vertical-align: top; padding: 1.6mm 2mm; border: 1px solid #e5e7eb; }
        th { background: #f3f4f6; font-weight: bold; font-size: 8.5pt; }
        .kv th { width: 34%; }
        .notice { border: 1px solid #fcd34d; background: #fffbeb; padding: 3mm; margin: 3mm 0; font-size: 8.5pt; }
        .source { display: inline-block; font-size: 7.5pt; font-weight: bold; padding: 0.5mm 2mm; border-radius: 2mm; background: #ccfbf1; color: #115e59; margin-bottom: 1.5mm; }
        .source.official { background: #dbeafe; color: #1e40af; }
        .source.professional { background: #ede9fe; color: #5b21b6; }
        .source.parent { background: #fef3c7; color: #92400e; }
        .muted { color: #6b7280; }
        .risk-low { color: #15803d; font-weight: bold; }
        .risk-medium { color: #b45309; font-weight: bold; }
        .risk-high { color: #b91c1c; font-weight: bold; }
        .record { border: 1px solid #e5e7eb; padding: 3mm; margin-bottom: 3mm; page-break-inside: avoid; }
        .small { font-size: 8pt; }
        .keep { page-break-inside: avoid; }
    </style>
</head>
<body>
    <header>
        <span class="brand">Cognitia</span>
        <span class="meta">&nbsp;·&nbsp;{{ __('Consolidated developmental screening report') }}</span>
        <div class="meta">{{ __('Generated :date by :name (parent)', ['date' => $generatedAt->format('j M Y, g:i a'), 'name' => $generatedBy->name]) }}</div>
    </header>

    <footer>
        {{ __('Preliminary screening support only, not a diagnosis.') }}
        @if ($instrument) {{ __('M-CHAT-R/F') }} {{ $instrument->copyright_notice }}. @endif
        <span style="float: right;">{{ __('Page') }} <span class="page"></span></span>
    </footer>

    <h1>{{ $child->display_name }}</h1>
    <table class="kv">
        <tr><th>{{ __('Date of birth') }}</th><td>{{ $child->date_of_birth->format('j M Y') }} ({{ __(':age months on the date of this report', ['age' => $ageInMonths]) }})</td></tr>
        @if ($child->sex)<tr><th>{{ __('Sex') }}</th><td>{{ $child->sex->label() }}</td></tr>@endif
        @if ($child->care_setting)<tr><th>{{ __('Care setting') }}</th><td>{{ $child->care_setting }}</td></tr>@endif
        <tr><th>{{ __('Report prepared by') }}</th><td>{{ $generatedBy->name }} ({{ __('parent') }})</td></tr>
        <tr><th>{{ __('Contents') }}</th><td>
            {{ trans_choice(':count M-CHAT-R screening|:count M-CHAT-R screenings', $assessments->count()) }} ·
            {{ trans_choice(':count appointment|:count appointments', $appointments->count()) }}
            @if ($includeObservations) · {{ trans_choice(':count observation|:count observations', $observations->count()) }}@if ($since) {{ __('since :date', ['date' => $since->format('j M Y')]) }}@endif @endif
        </td></tr>
    </table>

    <div class="notice">
        <strong>{{ __('For the professional reading this report:') }}</strong>
        {{ __('Cognitia is a rule-based screening support system. M-CHAT-R results below were produced from the parent\'s answers using the published M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009). Observations are supplementary records written independently by the people named; they are not part of the M-CHAT-R and were never added to its score. Nothing in this report is a diagnosis.') }}
    </div>

    {{-- Screening results --}}
    <h2>{{ __('1. M-CHAT-R screening results') }}</h2>

    @forelse ($assessments as $assessment)
        @php($snapshot = $assessment->result_snapshot)
        <div class="record">
            <span class="source official">{{ __('Official M-CHAT-R · parent report') }}</span>
            <h3>
                {{ $assessment->completed_at?->format('j M Y') }} · {{ __('age :age months', ['age' => $assessment->child_age_months]) }} ·
                <span class="risk-{{ $assessment->risk_level?->value }}">{{ $assessment->risk_level?->label() }}</span>
                · {{ __('total score :score / 20', ['score' => $assessment->total_score]) }}
            </h3>
            <table class="kv">
                <tr><th>{{ __('Completed by') }}</th><td>{{ $assessment->completedBy?->name ?? __('Former account') }} ({{ __('parent') }})</td></tr>
                <tr><th>{{ __('Items answered with the at-risk response') }}</th><td>{{ $snapshot['failed_items'] === [] ? __('none') : implode(', ', $snapshot['failed_items']) }}</td></tr>
                <tr><th>{{ __('Interpretation') }}</th><td>{{ $snapshot['recommendation']['explanation'] }} {{ $assessment->outcome?->label() }}.</td></tr>
                <tr><th>{{ __('Recommended next step') }}</th><td>{{ $snapshot['recommendation']['recommendation_text'] }}</td></tr>
                <tr><th>{{ __('Follow-up status') }}</th><td>{{ $followupStatuses[$assessment->id]['label'] }}. {{ $followupStatuses[$assessment->id]['description'] }}</td></tr>
                <tr><th>{{ __('Rules applied') }}</th><td class="small">
                    @foreach ($snapshot['fired_rules'] as $rule)
                        <div>{{ $rule['code'] }}: {{ $rule['statement'] }}</div>
                    @endforeach
                    <div class="muted">{{ __('Instrument :instrument (:version); rule set :ruleSet', ['instrument' => $snapshot['instrument']['name'], 'version' => $snapshot['instrument']['version_label'], 'ruleSet' => $snapshot['rule_set']['version_label']]) }}</div>
                </td></tr>
            </table>

            @if ($assessment->followupResult)
                @php($followup = $assessment->followupResult)
                <span class="source professional">{{ __('M-CHAT-R/F Follow-Up interview · professional, recorded by the parent') }}</span>
                <table class="kv">
                    <tr><th>{{ __('Interview date') }}</th><td>{{ $followup->interviewed_on->format('j M Y') }}@if ($followup->interviewer_name) · {{ $followup->interviewer_name }}@endif</td></tr>
                    <tr><th>{{ __('Item results') }}</th><td>
                        @foreach ($followup->itemResults->sortBy('checklistItem.item_number') as $itemResult)
                            {{ __('Item :n', ['n' => $itemResult->checklistItem->item_number]) }}: {{ $itemResult->result->label() }} ({{ $itemResult->result->description() }})@if (! $loop->last), @endif
                        @endforeach
                    </td></tr>
                    <tr><th>{{ __('Follow-Up result') }}</th><td><strong>{{ $followup->outcome->label() }}</strong> · {{ __(':count item(s) failed', ['count' => $followup->fail_count]) }}</td></tr>
                </table>
            @endif

            @if ($includeAnswers)
                <table class="small keep">
                    <tr><th style="width: 6%">#</th><th>{{ __('Question (as answered by the parent)') }}</th><th style="width: 11%">{{ __('Answer') }}</th><th style="width: 11%">{{ __('At risk') }}</th></tr>
                    @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                        <tr>
                            <td>{{ $response->checklistItem->item_number }}</td>
                            <td>{{ $response->checklistItem->question_text }}</td>
                            <td>{{ $response->answer->label() }}</td>
                            <td>{{ $response->is_risk ? __('Yes') : '—' }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    @empty
        <p class="muted">{{ __('No M-CHAT-R screening has been completed.') }}</p>
    @endforelse

    {{-- Appointments --}}
    <h2>{{ __('2. Appointments and follow-up') }}</h2>
    @if ($appointments->isEmpty())
        <p class="muted">{{ __('No appointments recorded.') }}</p>
    @else
        <span class="source parent">{{ __('Recorded by the parent') }}</span>
        <table class="small">
            <tr><th>{{ __('Date') }}</th><th>{{ __('Type') }}</th><th>{{ __('With / where') }}</th><th>{{ __('Status') }}</th><th>{{ __('Outcome notes') }}</th></tr>
            @foreach ($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->scheduled_at->format('j M Y, g:i a') }}</td>
                    <td>{{ $appointment->type->label() }}</td>
                    <td>{{ collect([$appointment->provider, $appointment->location])->filter()->implode(' · ') ?: '—' }}</td>
                    <td>{{ $appointment->status->label() }}</td>
                    <td>{{ $appointment->outcome_notes ?: '—' }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- Observations --}}
    @if ($includeObservations)
        <h2>{{ __('3. Observations from people who know the child') }}</h2>
        <p class="small muted">{{ __('Each observation was written independently by the person named and is reproduced as submitted. Observations are supplementary context, not part of the M-CHAT-R, and were not used in any score.') }}</p>

        @forelse ($observations as $report)
            <div class="record">
                <span class="source">{{ $report->observer_role->label() }} · {{ $report->observer_name }}@if ($report->relationship_label) ({{ $report->relationship_label }})@endif</span>
                <h3>{{ $report->observed_on->format('j M Y') }} · {{ $report->environment->label() }}@if ($report->environment_detail) · {{ $report->environment_detail }}@endif</h3>
                @if ($report->supersedes_id)<p class="small muted">{{ __('Amendment of an earlier observation by the same observer.') }}</p>@endif
                @foreach ($report->responses as $response)
                    <p><strong>{{ $response->area_snapshot }}:</strong> {{ $response->response }}</p>
                @endforeach
                @if ($report->content)
                    <p><strong>{{ __('General notes') }}:</strong> {{ $report->content }}</p>
                @endif
                <p class="small muted">{{ __('Submitted :date', ['date' => $report->submitted_at->format('j M Y, g:i a')]) }}</p>
            </div>
        @empty
            <p class="muted">{{ __('No observations in this period.') }}</p>
        @endforelse
    @endif

    <h2>{{ __('Important') }}</h2>
    <p class="small">{{ __('This report supports, and does not replace, assessment by a qualified healthcare professional. The M-CHAT-R is validated for children aged 16 to 30 months. If the parent or a professional is concerned about the child\'s development, an assessment should be sought regardless of the screening result.') }}</p>
</body>
</html>
