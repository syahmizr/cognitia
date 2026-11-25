<?php

namespace App\Services\History;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Builds a single chronological history of a child's records. Each entry keeps its own
 * source (parent, educator, caregiver, the M-CHAT-R, a professional appointment); records
 * are listed side by side and never merged or re-scored.
 */
class DevelopmentalTimeline
{
    /**
     * The kinds of entry the timeline can contain.
     */
    public const KINDS = ['screening', 'followup', 'observation', 'appointment', 'profile'];

    /**
     * Build the timeline, newest first.
     *
     * @param  array<int, string>  $kinds
     * @return Collection<int, array{kind: string, date: CarbonInterface, title: string, source: string, detail: string, tone: string, icon: string, url: string|null, role: string|null, environment: string|null}>
     */
    public function for(ChildProfile $child, array $kinds = self::KINDS, ?string $observerRole = null): Collection
    {
        $entries = collect();

        if (in_array('profile', $kinds, true)) {
            $entries->push([
                'kind' => 'profile',
                'date' => $child->created_at ?? now(),
                'title' => __('Child profile created'),
                'source' => __('Parent'),
                'detail' => __('Born :date', ['date' => $child->date_of_birth->format('j M Y')]),
                'tone' => 'zinc',
                'icon' => 'user-plus',
                'url' => null,
                'role' => 'parent',
                'environment' => null,
            ]);
        }

        $assessments = $child->assessments()->completed()->with(['followupResult', 'instrumentVersion'])->get();

        if (in_array('screening', $kinds, true)) {
            $assessments->each(fn (Assessment $assessment) => $entries->push([
                'kind' => 'screening',
                'date' => $assessment->completed_at ?? $assessment->created_at ?? now(),
                'title' => $assessment->isAqChild()
                    ? __('AQ-Child screening: :status (score :score/:max)', ['status' => $assessment->reachedAqCutOff() ? __('at or above the cut-off') : __('below the cut-off'), 'score' => $assessment->total_score, 'max' => $assessment->maxScore()])
                    : __('M-CHAT-R screening: :risk (score :score/20)', ['risk' => $assessment->risk_level?->label(), 'score' => $assessment->total_score]),
                'source' => $assessment->isAqChild() ? __('Malay AQ-Child, parent report') : __('Official M-CHAT-R, parent report'),
                'detail' => $assessment->outcome?->label() ?? '',
                'tone' => $assessment->isAqChild() ? ($assessment->reachedAqCutOff() ? 'amber' : 'green') : ($assessment->risk_level?->color() ?? 'zinc'),
                'icon' => 'clipboard-document-check',
                'url' => route('assessments.show', $assessment),
                'role' => 'parent',
                'environment' => null,
            ]));
        }

        if (in_array('followup', $kinds, true)) {
            $assessments->filter(fn (Assessment $assessment) => $assessment->followupResult !== null)
                ->each(fn (Assessment $assessment) => $entries->push([
                    'kind' => 'followup',
                    'date' => $assessment->followupResult->interviewed_on,
                    'title' => __('Follow-Up interview: :outcome', ['outcome' => $assessment->followupResult->outcome->label()]),
                    'source' => __('Professional interview, recorded by the parent'),
                    'detail' => __(':count item(s) still failed', ['count' => $assessment->followupResult->fail_count]).($assessment->followupResult->interviewer_name ? ' · '.$assessment->followupResult->interviewer_name : ''),
                    'tone' => $assessment->followupResult->outcome->isReferral() ? 'red' : 'green',
                    'icon' => 'clipboard-document-list',
                    'url' => route('assessments.show', $assessment),
                    'role' => 'parent',
                    'environment' => null,
                ]));
        }

        if (in_array('observation', $kinds, true)) {
            $observations = $child->observationReports()->with('responses');

            if ($observerRole !== null) {
                $observations->where('observer_role', $observerRole);
            }

            $observations->get()->each(fn (ObservationReport $report) => $entries->push([
                'kind' => 'observation',
                'date' => $report->observed_on,
                'title' => $report->supersedes_id ? __('Observation (amendment)') : __('Observation'),
                'source' => $report->observer_name.' · '.$report->observer_role->label().($report->relationship_label ? ' ('.$report->relationship_label.')' : ''),
                'detail' => $report->environment->label().($report->responses->isNotEmpty() ? ' · '.$report->responses->pluck('area_snapshot')->implode(', ') : ''),
                'tone' => 'teal',
                'icon' => 'document-text',
                'url' => route('observations.show', $report),
                'role' => $report->observer_role->value,
                'environment' => $report->environment->value,
            ]));
        }

        if (in_array('appointment', $kinds, true)) {
            $child->appointments()->get()->each(fn (Appointment $appointment) => $entries->push([
                'kind' => 'appointment',
                'date' => $appointment->scheduled_at,
                'title' => $appointment->type->label(),
                'source' => collect([__('Appointment'), $appointment->provider, $appointment->location])->filter()->implode(' · '),
                'detail' => $appointment->status->label().($appointment->outcome_notes ? ' · '.$appointment->outcome_notes : ''),
                'tone' => $appointment->status === AppointmentStatus::Scheduled ? 'blue' : $appointment->status->color(),
                'icon' => $appointment->type->icon(),
                'url' => route('appointments.index'),
                'role' => 'parent',
                'environment' => null,
            ]));
        }

        return $entries->sortByDesc(fn (array $entry) => $entry['date']->getTimestamp())->values();
    }
}
