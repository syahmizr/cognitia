<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class SaveAppointment
{
    /**
     * Create or update an appointment for the parent's child.
     *
     * @param  array{type: string, provider?: string|null, location?: string|null, scheduled_at: string, status?: string, notes?: string|null, outcome_notes?: string|null, assessment_id?: int|null}  $attributes
     *
     * @throws ValidationException
     */
    public function handle(User $parent, ChildProfile $child, array $attributes, ?Appointment $appointment = null): Appointment
    {
        if ($appointment !== null && $appointment->child_profile_id !== $child->id) {
            throw ValidationException::withMessages(['appointment' => __('This appointment does not belong to your child.')]);
        }

        $assessmentId = $attributes['assessment_id'] ?? null;

        if ($assessmentId !== null && ! $child->assessments()->completed()->whereKey($assessmentId)->exists()) {
            throw ValidationException::withMessages(['assessment_id' => __('Choose one of your child\'s completed screenings.')]);
        }

        $values = [
            'type' => $attributes['type'],
            'provider' => $attributes['provider'] ?? null,
            'location' => $attributes['location'] ?? null,
            'scheduled_at' => $attributes['scheduled_at'],
            'status' => $attributes['status'] ?? AppointmentStatus::Scheduled->value,
            'notes' => $attributes['notes'] ?? null,
            'outcome_notes' => $attributes['outcome_notes'] ?? null,
            'assessment_id' => $assessmentId,
        ];

        if ($appointment === null) {
            $appointment = $child->appointments()->create([...$values, 'created_by_user_id' => $parent->id]);
            AuditLog::record('appointment.created', $appointment, $child->id, ['type' => $values['type']], $parent);

            return $appointment;
        }

        if ($appointment->scheduled_at->ne(now()->parse($values['scheduled_at']))) {
            $values['reminder_sent_at'] = null;
        }

        $appointment->update($values);
        AuditLog::record('appointment.updated', $appointment, $child->id, ['status' => $appointment->status->value], $parent);

        return $appointment;
    }
}
