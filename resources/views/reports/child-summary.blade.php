<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ __('Developmental Screening Summary Report') }} · {{ $reference }}</title>
    <style>
        @page { margin: 32mm 18mm 24mm 18mm; }

        /* Black and white only, so the report prints and photocopies cleanly. */
        body { font-family: 'DejaVu Serif', serif; font-size: 9pt; color: #000000; background: #ffffff; line-height: 1.45; }

        /* Running letterhead and footer */
        #letterhead { position: fixed; top: -24mm; left: 0; right: 0; height: 18mm; }
        #letterhead table { border: none; margin: 0; }
        #letterhead td { border: none; padding: 0; vertical-align: bottom; }
        #letterhead .wordmark { font-size: 16pt; font-weight: bold; letter-spacing: 2pt; }
        #letterhead .tagline { font-size: 7pt; font-style: italic; }
        #letterhead .doc { text-align: right; font-size: 7.5pt; }
        #letterhead .confidential { display: inline-block; border: 1px solid #000000; font-size: 7pt; font-weight: bold; letter-spacing: 1.5pt; padding: 0.6mm 2mm; margin-bottom: 1mm; }
        #letterhead .rule { border-bottom: 1.5pt solid #000000; margin-top: 2mm; }
        #letterhead .rule-thin { border-bottom: 0.5pt solid #000000; margin-top: 0.6mm; }

        #footer { position: fixed; bottom: -17mm; left: 0; right: 0; height: 12mm; border-top: 0.5pt solid #000000; padding-top: 1.5mm; font-size: 6.8pt; }
        #footer table { border: none; margin: 0; }
        #footer td { border: none; padding: 0; vertical-align: top; }

        /* Title block */
        .title { text-align: center; margin: 0 0 1mm; font-size: 14pt; font-weight: bold; letter-spacing: 1pt; text-transform: uppercase; }
        .subtitle { text-align: center; font-size: 8.5pt; font-style: italic; margin-bottom: 5mm; }

        /* Sections */
        h2 { font-size: 10.5pt; font-weight: bold; border-bottom: 1pt solid #000000; padding: 0 0 1mm; margin: 6mm 0 2.5mm; text-transform: uppercase; letter-spacing: 0.8pt; page-break-after: avoid; }
        h3 { font-size: 9.5pt; margin: 4mm 0 1.5mm; padding-bottom: 0.8mm; border-bottom: 0.5pt solid #000000; }
        p { margin: 0 0 2mm; text-align: justify; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 3mm; }
        th, td { text-align: left; vertical-align: top; padding: 1.4mm 2mm; border: 0.5pt solid #000000; }
        thead th { font-size: 7.8pt; text-transform: uppercase; letter-spacing: 0.3pt; border-bottom: 1pt solid #000000; }
        .particulars th { width: 24%; font-weight: bold; font-size: 8pt; }
        .particulars td { width: 26%; }
        .kv th { width: 30%; font-weight: bold; font-size: 8pt; }
        .compact td, .compact th { padding: 1mm 1.6mm; font-size: 7.8pt; }

        .source { font-size: 7.6pt; margin: 0 0 1.5mm; font-style: italic; }
        .source strong { font-style: normal; text-transform: uppercase; letter-spacing: 0.3pt; }
        .record { border: 0.5pt solid #000000; padding: 2.5mm 3mm; margin-bottom: 3mm; page-break-inside: avoid; }
        .record.long { page-break-inside: auto; }
        .record-title { font-weight: bold; margin-bottom: 1mm; }
        .label { font-weight: bold; }
        .muted { font-style: italic; }
        .center { text-align: center; }
        .tick { font-family: 'DejaVu Sans', sans-serif; text-align: center; }
        .nowrap { white-space: nowrap; }

        .notice { border: 0.5pt solid #000000; padding: 2.5mm 3mm; margin: 3mm 0; font-size: 8pt; text-align: justify; }

        .sign td { border: none; padding: 0 3mm 0 0; vertical-align: bottom; }
        .sign .line { border-bottom: 0.5pt solid #000000; height: 10mm; }
        .sign .caption { font-size: 7.5pt; padding-top: 1mm; }
        .ruled div { border-bottom: 0.5pt dotted #000000; height: 7mm; }
        .sign td.stamp { border: 0.5pt dashed #000000; height: 24mm; text-align: center; vertical-align: middle; font-size: 7.5pt; font-style: italic; }

        .end { text-align: center; font-size: 7.5pt; margin-top: 6mm; letter-spacing: 1pt; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    {{-- Running letterhead --}}
    <div id="letterhead">
        <table>
            <tr>
                <td>
                    <div class="wordmark">COGNITIA</div>
                    <div class="tagline">{{ __('Web-Based Expert System for Autism Spectrum Disorder (Early Detection)') }}</div>
                </td>
                <td class="doc">
                    <span class="confidential">{{ __('CONFIDENTIAL') }}</span><br>
                    {{ __('Developmental Screening Summary Report') }}<br>
                    {{ __('Ref.') }} {{ $reference }}
                </td>
            </tr>
        </table>
        <div class="rule"></div>
        <div class="rule-thin"></div>
    </div>

    {{-- Running footer --}}
    <div id="footer">
        <table>
            <tr>
                <td style="width: 70%;">
                    {{ __('Preliminary screening support only. This report is not a diagnosis.') }}
                    @if ($hasMchat || ($instrument && ! $hasAqChild)) {{ __('M-CHAT-R/F') }} © 2009 Robins, Fein & Barton.@endif
                    @if ($hasAqChild) AQ-Child ©BA-SBC-SW-CA.@endif
                    <br>{{ __('Generated :date · Ref. :ref', ['date' => $generatedAt->translatedFormat('j F Y, g:i a'), 'ref' => $reference]) }}
                </td>
                {{-- "Page X of Y" is stamped here by ChildReportBuilder::pdf() --}}
                <td style="width: 30%;"></td>
            </tr>
        </table>
    </div>

    {{-- Title --}}
    <div class="title">{{ __('Developmental Screening Summary Report') }}</div>
    <div class="subtitle">{{ __('Prepared for the attending healthcare professional') }}</div>

    {{-- A. Particulars --}}
    <h2>{{ __('A. Particulars of the child') }}</h2>
    <table class="particulars">
        <tr>
            <th>{{ __('Name') }}</th><td>{{ $child->display_name }}</td>
            <th>{{ __('Date of birth') }}</th><td>{{ $child->date_of_birth->translatedFormat('j F Y') }}</td>
        </tr>
        <tr>
            <th>{{ __('Age at report date') }}</th><td>{{ __(':age months', ['age' => $ageInMonths]) }}</td>
            <th>{{ __('Sex') }}</th><td>{{ $child->sex?->label() ?? __('Not stated') }}</td>
        </tr>
        <tr>
            <th>{{ __('Care setting') }}</th><td colspan="3">{{ $child->care_setting ?: __('Not stated') }}</td>
        </tr>
    </table>

    {{-- B. Report details --}}
    <h2>{{ __('B. Report details') }}</h2>
    <table class="kv">
        <tr><th>{{ __('Reference number') }}</th><td>{{ $reference }}</td></tr>
        <tr><th>{{ __('Date generated') }}</th><td>{{ $generatedAt->translatedFormat('j F Y, g:i a') }}</td></tr>
        <tr><th>{{ __('Prepared by') }}</th><td>{{ $generatedBy->name }} ({{ $relationship }}, {{ __('primary carer and account holder') }})</td></tr>
        <tr><th>{{ __('Screening instrument') }}</th><td>
            @forelse ($instrumentsUsed as $used)
                {{ $used->name }} · {{ $used->version_label }} · {{ $used->languageName() }}@if (! $loop->last)<br>@endif
            @empty
                {{ $instrument ? $instrument->name.' · '.$instrument->version_label : __('Not available') }}
            @endforelse
        </td></tr>
        <tr><th>{{ __('Observation period') }}</th><td>{{ $includeObservations ? $periodLabel : __('Observations not included') }}</td></tr>
        <tr><th>{{ __('Contents') }}</th><td>
            {{ trans_choice(':count screening|:count screenings', $assessments->count()) }};
            {{ trans_choice(':count appointment|:count appointments', $appointments->count()) }}@if ($includeObservations);
            {{ trans_choice(':count observation|:count observations', $observations->count()) }}@endif.
        </td></tr>
    </table>

    <div class="notice">
        <span class="label">{{ __('Note to the professional.') }}</span>
        {{ __('Cognitia is a rule-based screening support system. M-CHAT-R results were produced from the parent\'s answers using the published M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009), reproduced with the authors\' permission. Observations are supplementary records written independently by the persons named; they are not part of the M-CHAT-R and were never added to its score. The source of every record is stated. Nothing in this report constitutes a diagnosis.') }}
        @if ($hasAqChild) {{ __('AQ-Child results were produced from the parent\'s answers to the 41-item Malay AQ-Child (item set and cut-off from Hashmi et al., 2021), scoring each item 0 to 3 in the direction of the original AQ-Child scoring key (Autism Research Centre, 2008). They are never combined with M-CHAT-R results.') }}@endif
    </div>

    {{-- C. Summary of findings --}}
    <h2>{{ __('C. Summary of findings') }}</h2>
    @if ($assessments->isEmpty())
        <p class="muted">{{ __('No screening has been completed.') }}</p>
    @else
        <table class="compact">
            <thead>
                <tr>
                    <th class="nowrap">{{ __('Date') }}</th>
                    <th>{{ __('Age') }}</th>
                    <th>{{ __('Score') }}</th>
                    <th>{{ __('Risk level') }}</th>
                    <th>{{ __('Outcome') }}</th>
                    <th>{{ __('Follow-up status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assessments as $assessment)
                    <tr>
                        <td class="nowrap">{{ $assessment->completed_at?->translatedFormat('j M Y') }}</td>
                        <td class="nowrap">{{ __(':age mo', ['age' => $assessment->child_age_months]) }}</td>
                        <td class="nowrap">{{ $assessment->instrumentVersion->shortName() }} · {{ $assessment->total_score }} / {{ $assessment->maxScore() }}</td>
                        @if ($assessment->isAqChild())
                            <td><span class="label">{{ $assessment->reachedAqCutOff() ? __('At or above the cut-off') : __('Below the cut-off') }}</span></td>
                            <td>{{ __('Cut-off :n', ['n' => $assessment->result_snapshot['aq']['cut_off']]) }}</td>
                            <td>{{ __('Not applicable') }}</td>
                        @else
                            <td><span class="label">{{ $assessment->risk_level?->label() }}</span></td>
                            <td>{{ $assessment->finalOutcome()?->label() }}</td>
                            <td>{{ $followupStatuses[$assessment->id]['label'] }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($hasMchat)
            <p class="muted" style="font-size: 7.5pt;">{{ __('Score bands (M-CHAT-R/F algorithm): 0–2 low risk; 3–7 medium risk (Follow-Up interview required; 2 or more items failed at Follow-Up = screen positive); 8–20 high risk (refer for diagnostic evaluation).') }}</p>
        @endif
        @if ($hasAqChild)
            <p class="muted" style="font-size: 7.5pt;">{{ __('AQ-Child (Malay, 41 items): total 0–123; 63 or more reaches the cut-off reported by Hashmi et al. (2021). It has no Follow-Up interview and is not a diagnosis.') }}</p>
        @endif
    @endif

    {{-- D. Screening details --}}
    @if ($assessments->isNotEmpty())
        <h2>{{ __('D. Screening details') }}</h2>

        @foreach ($assessments as $assessment)
            @php($snapshot = $assessment->result_snapshot)
            @if ($assessment->isAqChild())
                <div class="record long">
                    <div class="source"><strong>{{ __('Source:') }}</strong> {{ __('Malay AQ-Child (41 items) · parent report, completed by :name (parent)', ['name' => $assessment->completedBy?->name ?? __('former account')]) }}</div>
                    <div class="record-title">D{{ $loop->iteration }}. {{ __('Screening of :date (age :age months)', ['date' => $assessment->completed_at?->translatedFormat('j F Y'), 'age' => $assessment->child_age_months]) }}</div>
                    <table class="kv compact">
                        <tr><th>{{ __('Instrument') }}</th><td>{{ $snapshot['instrument']['name'] }} · {{ $snapshot['instrument']['version_label'] }} · {{ __('Bahasa Melayu') }}</td></tr>
                        <tr><th>{{ __('Total score') }}</th><td>{{ $assessment->total_score }} / {{ $assessment->maxScore() }} · <span class="label">{{ $assessment->reachedAqCutOff() ? __('At or above the cut-off') : __('Below the cut-off') }}</span></td></tr>
                        <tr><th>{{ __('Cut-off') }}</th><td>{{ $snapshot['aq']['cut_off'] }} ({{ $snapshot['aq']['cut_off_source'] }})</td></tr>
                        <tr><th>{{ __('Scoring') }}</th><td>{{ $assessment->scoring_algorithm_version }}. {{ __('Not combined with any M-CHAT-R result or observation.') }}</td></tr>
                    </table>
                    @if ($includeAnswers)
                        <table class="compact">
                            <thead>
                                <tr><th style="width: 5%;">{{ __('No.') }}</th><th style="width: 8%;" class="center nowrap">{{ __('Original item') }}</th><th>{{ __('Item (as presented to the parent)') }}</th><th style="width: 16%;" class="center">{{ __('Answer') }}</th><th style="width: 8%;" class="center">{{ __('Score') }}</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                                    <tr>
                                        <td class="center">{{ $response->checklistItem->item_number }}</td>
                                        <td class="center">{{ $response->checklistItem->originalNumber() }}</td>
                                        <td>{{ $response->checklistItem->question_text }}</td>
                                        <td class="center">{{ $response->labelIn('ms') }}</td>
                                        <td class="center">{{ $response->item_score }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
                @continue
            @endif
            <div class="record long">
                <div class="source"><strong>{{ __('Source:') }}</strong> {{ __('Official M-CHAT-R · parent report, completed by :name (parent)', ['name' => $assessment->completedBy?->name ?? __('former account')]) }}</div>
                <div class="record-title">D{{ $loop->iteration }}. {{ __('Screening of :date (age :age months)', ['date' => $assessment->completed_at?->translatedFormat('j F Y'), 'age' => $assessment->child_age_months]) }}</div>

                <table class="kv compact">
                    <tr><th>{{ __('Questionnaire language') }}</th><td>{{ $assessment->questionnaireLanguage() === 'en' ? __('English') : __('Bahasa Melayu') }} · {{ $snapshot['instrument']['version_label'] }}</td></tr>
                    <tr><th>{{ __('Total score') }}</th><td>{{ $assessment->total_score }} / 20 · <span class="label">{{ $assessment->risk_level?->label() }}</span></td></tr>
                    <tr><th>{{ __('Items with at-risk response') }}</th><td>{{ $snapshot['failed_items'] === [] ? __('None') : implode(', ', $snapshot['failed_items']) }}</td></tr>
                    <tr><th>{{ __('Interpretation') }}</th><td>{{ $snapshot['recommendation']['explanation'] }} {{ $assessment->outcome?->label() }}.</td></tr>
                    <tr><th>{{ __('Recommended action') }}</th><td>{{ $snapshot['recommendation']['recommendation_text'] }}</td></tr>
                    <tr><th>{{ __('Follow-up status') }}</th><td>{{ $followupStatuses[$assessment->id]['label'] }}. {{ $followupStatuses[$assessment->id]['description'] }}</td></tr>
                    <tr><th>{{ __('Rules applied') }}</th><td>
                        @foreach ($snapshot['fired_rules'] as $rule)
                            {{ $rule['code'] }}: {{ $rule['statement'] }}@if (! $loop->last)<br>@endif
                        @endforeach
                        <br><span class="muted">{{ __('Rule set :ruleSet · :instrument (:version)', ['ruleSet' => $snapshot['rule_set']['version_label'], 'instrument' => $snapshot['instrument']['name'], 'version' => $snapshot['instrument']['version_label']]) }}</span>
                    </td></tr>
                </table>

                @if ($assessment->followupResult)
                    @php($followup = $assessment->followupResult)
                    <div class="source"><strong>{{ __('Source:') }}</strong> {{ __('M-CHAT-R/F Follow-Up interview conducted by a professional; results recorded by the parent') }}</div>
                    <table class="kv compact">
                        <tr><th>{{ __('Interview date') }}</th><td>{{ $followup->interviewed_on->translatedFormat('j F Y') }}@if ($followup->interviewer_name) · {{ __('Interviewer: :name', ['name' => $followup->interviewer_name]) }}@endif</td></tr>
                        <tr><th>{{ __('Item results') }}</th><td>
                            @foreach ($followup->itemResults->sortBy('checklistItem.item_number') as $itemResult)
                                {{ __('Item :n', ['n' => $itemResult->checklistItem->item_number]) }}: {{ $itemResult->result->label() }} ({{ $itemResult->result->description() }})@if (! $loop->last); @endif
                            @endforeach
                        </td></tr>
                        <tr><th>{{ __('Follow-Up result') }}</th><td><span class="label">{{ $followup->outcome->label() }}</span> · {{ __(':count item(s) failed', ['count' => $followup->fail_count]) }}</td></tr>
                    </table>
                @endif

                @if ($includeAnswers)
                    <table class="compact">
                        <thead>
                            <tr><th style="width: 5%;">{{ __('No.') }}</th><th>{{ __('Item (as presented to the parent)') }}</th><th style="width: 11%;" class="center">{{ __('Answer') }}</th><th style="width: 12%;" class="center nowrap">{{ __('At risk') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                                <tr>
                                    <td class="center">{{ $response->checklistItem->item_number }}</td>
                                    <td>{{ $response->checklistItem->question_text }}</td>
                                    <td class="center">{{ $response->labelIn($assessment->questionnaireLanguage()) }}</td>
                                    <td class="tick">{{ $response->is_risk ? '✓' : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endforeach
    @endif

    {{-- E. Appointments --}}
    <h2>{{ __('E. Appointments and follow-up') }}</h2>
    @if ($appointments->isEmpty())
        <p class="muted">{{ __('No appointments have been recorded.') }}</p>
    @else
        <div class="source"><strong>{{ __('Source:') }}</strong> {{ __('Recorded by the parent') }}</div>
        <table class="compact">
            <thead>
                <tr><th class="nowrap">{{ __('Date and time') }}</th><th>{{ __('Type') }}</th><th>{{ __('With / location') }}</th><th>{{ __('Status') }}</th><th>{{ __('Outcome notes') }}</th></tr>
            </thead>
            <tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td class="nowrap">{{ $appointment->scheduled_at->translatedFormat('j M Y, g:i a') }}</td>
                        <td>{{ $appointment->type->label() }}</td>
                        <td>{{ collect([$appointment->provider, $appointment->location])->filter()->implode(' · ') ?: '—' }}</td>
                        <td>{{ $appointment->status->label() }}</td>
                        <td>{{ $appointment->outcome_notes ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- F. Observations --}}
    @if ($includeObservations)
        <h2>{{ __('F. Observations by persons who know the child') }}</h2>
        <p style="font-size: 8pt;">{{ __('Each observation below was written independently by the person named and is reproduced as submitted. Observations are supplementary context only; they are not part of the M-CHAT-R or the AQ-Child and were not used in any score.') }}</p>

        @forelse ($observations as $report)
            <div class="record">
                <div class="source"><strong>{{ __('Source:') }}</strong> {{ $report->observer_role->label() }} · {{ $report->observer_name }}@if ($report->relationship_label) ({{ $report->relationship_label }})@endif</div>
                <div class="record-title">F{{ $loop->iteration }}. {{ __('Observed :date · Setting: :setting', ['date' => $report->observed_on->translatedFormat('j F Y'), 'setting' => $report->environment->label()]) }}@if ($report->environment_detail) ({{ $report->environment_detail }})@endif</div>
                @if ($report->supersedes_id)<p class="muted" style="font-size: 7.5pt;">{{ __('This is an amendment of an earlier observation by the same observer.') }}</p>@endif
                <table class="kv compact">
                    @foreach ($report->responses as $response)
                        <tr><th>{{ $response->area_snapshot }}</th><td>{{ $response->response }}</td></tr>
                    @endforeach
                    @if ($report->content)
                        <tr><th>{{ __('General notes') }}</th><td>{{ $report->content }}</td></tr>
                    @endif
                </table>
                <div class="muted" style="font-size: 7.2pt;">{{ __('Submitted :date', ['date' => $report->submitted_at->translatedFormat('j F Y, g:i a')]) }}</div>
            </div>
        @empty
            <p class="muted">{{ __('No observations were recorded in this period.') }}</p>
        @endforelse
    @endif

    {{-- G. Declaration and professional review --}}
    <div style="page-break-inside: avoid;">
        <h2>{{ __('G. Declaration and professional review') }}</h2>

        <h3>{{ __('Declaration by parent') }}</h3>
        <p style="font-size: 8pt;">{{ __('I confirm that the screening answers and the information I recorded in this report are true to the best of my knowledge.') }}</p>
        <table class="sign">
            <tr>
                <td style="width: 60%;"><div class="line"></div><div class="caption">{{ __('Signature of parent / guardian') }} · {{ $generatedBy->name }}</div></td>
                <td style="width: 40%;"><div class="line"></div><div class="caption">{{ __('Date') }}</div></td>
            </tr>
        </table>

        <h3>{{ __('For professional use') }}</h3>
        <div class="ruled"><div></div><div></div><div></div><div></div></div>
        <table class="sign" style="margin-top: 4mm;">
            <tr>
                <td style="width: 40%;"><div class="line"></div><div class="caption">{{ __('Name and designation') }}</div></td>
                <td style="width: 30%;"><div class="line"></div><div class="caption">{{ __('Signature and date') }}</div></td>
                <td style="width: 30%;" class="stamp">{{ __('Official stamp') }}</td>
            </tr>
        </table>
    </div>

    <div class="notice" style="margin-top: 5mm;">
        <span class="label">{{ __('Important.') }}</span>
        {{ __('This report supports, and does not replace, assessment by a qualified healthcare professional. The M-CHAT-R is validated for children aged 16 to 30 months, and the Malay AQ-Child was studied in children aged 6 to 12 years. If the parent or a professional is concerned about the child\'s development, an assessment should be sought regardless of the screening result.') }}
    </div>

    <div class="end">— {{ __('END OF REPORT') }} · {{ $reference }} —</div>
</body>
</html>
