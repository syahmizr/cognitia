{{--
    The contents of the appointment preparation pack, shared by the on-screen preview and the PDF.
    Expects the array from PreparationPack::packData(). Plain markup, so it prints in black and white.
--}}
@php
    $status = function ($assessment): string {
        if ($assessment->isAqChild()) {
            return match ($assessment->reachedAqCutOff()) {
                true => __('At or above the cut-off'),
                false => __('Below the cut-off'),
                default => __('No result'),
            };
        }

        return $assessment->risk_level?->label() ?? __('No result');
    };
@endphp

<p class="pp-notice"><strong>{{ __('Parent-prepared information for professional discussion. This document is not a diagnostic report.') }}</strong></p>

@if ($appointment)
    <h2>{{ __('Appointment') }}</h2>
    <p>{{ $appointment->type->label() }}, {{ $appointment->scheduled_at->translatedFormat('j F Y, g:i a') }}@if ($appointment->provider), {{ $appointment->provider }}@endif @if ($appointment->location), {{ $appointment->location }}@endif</p>
@endif

@if ($includeProfile)
    <h2>{{ __('Child') }}</h2>
    <table class="pp-kv">
        <tr><th>{{ __('Name') }}</th><td>{{ $child->display_name }}</td></tr>
        <tr><th>{{ __('Date of birth') }}</th><td>{{ $child->date_of_birth->translatedFormat('j F Y') }} ({{ \App\Models\ChildProfile::ageLabel($ageInMonths) }})</td></tr>
        @if ($child->care_setting)<tr><th>{{ __('Care setting') }}</th><td>{{ $child->care_setting }}</td></tr>@endif
        @if ($child->developmental_notes)<tr><th>{{ __('Parent\'s notes') }}</th><td>{{ $child->developmental_notes }}</td></tr>@endif
    </table>
    <p class="pp-source">{{ __('Source: entered by the parent in Cognitia.') }}</p>
@endif

@if ($questions !== [])
    <h2>{{ __('Questions for the professional') }}</h2>
    <ol>
        @foreach ($questions as $question)<li>{{ $question }}</li>@endforeach
    </ol>
@endif

@if ($notes !== '')
    <h2>{{ __('Notes from the parent') }}</h2>
    <p style="white-space: pre-line">{{ $notes }}</p>
@endif

@if ($assessments->isNotEmpty())
    <h2>{{ __('Screening summaries') }}</h2>
    <table class="pp-table">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Instrument and version') }}</th><th>{{ __('Age') }}</th><th>{{ __('Score') }}</th><th>{{ __('Result') }}</th></tr></thead>
        <tbody>
            @foreach ($assessments as $assessment)
                <tr>
                    <td>{{ $assessment->completed_at?->translatedFormat('j M Y') }}</td>
                    <td>{{ $assessment->instrumentVersion->shortName() }} ({{ $assessment->instrumentVersion->version_label }})</td>
                    <td>{{ __(':age months', ['age' => $assessment->child_age_months]) }}</td>
                    <td>{{ $assessment->total_score ?? '–' }}@if ($assessment->total_score !== null) / {{ $assessment->instrumentVersion->maxScore() }}@endif</td>
                    <td>{{ $status($assessment) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="pp-source">{{ __('Source: screening questionnaires completed by the parent in Cognitia. A screening result is not a diagnosis.') }}</p>
@endif

@if ($observations->isNotEmpty())
    <h2>{{ __('Observations') }}</h2>
    @foreach ($observations as $observation)
        <div class="pp-record">
            <p><strong>{{ $observation->observed_on->translatedFormat('j M Y') }}</strong>, {{ $observation->environment->label() }}@if ($observation->environment_detail) ({{ $observation->environment_detail }})@endif</p>
            <p class="pp-source">{{ __('Recorded by :name, :role', ['name' => $observation->observer_name, 'role' => $observation->observer_role->label()]) }}@if ($observation->relationship_label), {{ $observation->relationship_label }}@endif</p>
            @foreach ($observation->responses as $response)
                <p><em>{{ $response->area_snapshot }}:</em> {{ $response->response }}</p>
            @endforeach
            @if ($observation->content)<p style="white-space: pre-line">{{ $observation->content }}</p>@endif
            @if ($observation->hasVoiceNote())<p class="pp-source">{{ __('A voice note (:length) is kept with this observation in Cognitia.', ['length' => $observation->voiceNoteLength()]) }}</p>@endif
        </div>
    @endforeach
    <p class="pp-source">{{ __('Supplementary observations. They are not part of any screening score.') }}</p>
@endif

@if ($appointments->isNotEmpty())
    <h2>{{ __('Previous appointments') }}</h2>
    <table class="pp-table">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Type') }}</th><th>{{ __('With') }}</th><th>{{ __('Status and outcome') }}</th></tr></thead>
        <tbody>
            @foreach ($appointments as $past)
                <tr>
                    <td>{{ $past->scheduled_at->translatedFormat('j M Y') }}</td>
                    <td>{{ $past->type->label() }}</td>
                    <td>{{ $past->provider ?? '–' }}</td>
                    <td>{{ $past->status->label() }}@if ($past->outcome_notes): {{ $past->outcome_notes }}@endif</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="pp-source">{{ __('Source: appointments recorded by the parent.') }}</p>
@endif

@if ($history->isNotEmpty())
    <h2>{{ __('Developmental history') }}</h2>
    <table class="pp-table">
        <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Event') }}</th><th>{{ __('Details') }}</th></tr></thead>
        <tbody>
            @foreach ($history as $entry)
                <tr><td>{{ $entry['date']->translatedFormat('j M Y') }}</td><td>{{ $entry['title'] }}</td><td>{{ $entry['detail'] ?? '' }}</td></tr>
            @endforeach
        </tbody>
    </table>
@endif

<p class="pp-source">{{ __('Prepared by :name on :date with Cognitia. Cognitia supports screening and record-keeping; it does not diagnose.', ['name' => $generatedBy, 'date' => $generatedAt->translatedFormat('j F Y')]) }}</p>
