<?php

namespace App\Services\Screening;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\ScreeningOutcome;
use App\Models\Appointment;
use App\Models\Assessment;

/**
 * Derives the follow-up status of a completed screening from its outcome, any recorded
 * Follow-Up result and the appointments the parent has recorded. It never changes the
 * screening result; it only reports what has happened since.
 */
class FollowupTracker
{
    /**
     * Describe where the screening stands in its follow-up pathway.
     *
     * @return array{label: string, tone: string, description: string, type: AppointmentType|null, appointment: Appointment|null}
     */
    public function statusFor(Assessment $assessment): array
    {
        // The AQ-Child has no Follow-Up interview and no referral rules; it only reports
        // whether the total reached the cut-off, as its result page explains.
        if ($assessment->isAqChild()) {
            return $assessment->reachedAqCutOff()
                ? ['label' => __('Share the result with a doctor'), 'tone' => 'amber', 'description' => __('The total reached the AQ-Child cut-off. The AQ-Child has no Follow-Up interview; talk to a doctor or qualified professional about the result.'), 'type' => null, 'appointment' => null]
                : ['label' => __('No Follow-Up interview'), 'tone' => 'green', 'description' => __('The AQ-Child has no Follow-Up interview. If you are still concerned, talk to a qualified professional.'), 'type' => null, 'appointment' => null];
        }

        $outcome = $assessment->finalOutcome();

        if ($outcome === ScreeningOutcome::FollowupRequired) {
            return $this->pathway($assessment, AppointmentType::FollowupInterview, __('Follow-Up interview'), __('Record the PASS/FAIL results from the interview to complete the screening.'));
        }

        if ($outcome !== null && $outcome->isReferral()) {
            return $this->pathway($assessment, AppointmentType::DiagnosticEvaluation, __('Diagnostic evaluation'), __('Keep the professional\'s report with your child\'s records.'));
        }

        return [
            'label' => __('No follow-up required'),
            'tone' => 'green',
            'description' => $outcome === ScreeningOutcome::RescreenAfter24Months
                ? __('Screen again after :date (24 months of age).', ['date' => $assessment->child->date_of_birth->copy()->addMonthsNoOverflow(24)->format('j M Y')])
                : __('Continue routine developmental monitoring.'),
            'type' => null,
            'appointment' => null,
        ];
    }

    /**
     * Report progress towards the appointment the outcome calls for.
     *
     * @return array{label: string, tone: string, description: string, type: AppointmentType, appointment: Appointment|null}
     */
    private function pathway(Assessment $assessment, AppointmentType $type, string $name, string $afterwards): array
    {
        $appointment = $this->relevantAppointment($assessment, $type);

        return match ($appointment?->status) {
            AppointmentStatus::Scheduled => $appointment->scheduled_at->isPast()
                ? ['label' => __(':name date has passed', ['name' => $name]), 'tone' => 'amber', 'description' => __('Update the appointment status: attended, missed or cancelled.'), 'type' => $type, 'appointment' => $appointment]
                : ['label' => __(':name scheduled', ['name' => $name]), 'tone' => 'blue', 'description' => __(':date:provider', ['date' => $appointment->scheduled_at->format('j M Y, g:i a'), 'provider' => $appointment->provider ? ' · '.$appointment->provider : '']), 'type' => $type, 'appointment' => $appointment],
            AppointmentStatus::Attended => ['label' => __(':name attended', ['name' => $name]), 'tone' => 'green', 'description' => $afterwards, 'type' => $type, 'appointment' => $appointment],
            default => ['label' => __(':name not yet booked', ['name' => $name]), 'tone' => 'amber', 'description' => __('Book an appointment with a qualified professional and record it in Cognitia.'), 'type' => $type, 'appointment' => $appointment],
        };
    }

    /**
     * Find the most relevant appointment of the given type: one linked to this screening,
     * otherwise the latest one for the child dated on or after the screening.
     */
    private function relevantAppointment(Assessment $assessment, AppointmentType $type): ?Appointment
    {
        $query = Appointment::query()
            ->where('child_profile_id', $assessment->child_profile_id)
            ->where('type', $type)
            ->whereIn('status', [AppointmentStatus::Scheduled, AppointmentStatus::Attended]);

        $linked = (clone $query)->where('assessment_id', $assessment->id)->latest('scheduled_at')->first();

        if ($linked !== null) {
            return $linked;
        }

        return $query
            ->where('scheduled_at', '>=', $assessment->completed_at?->copy()->startOfDay() ?? now())
            ->latest('scheduled_at')
            ->first();
    }
}
