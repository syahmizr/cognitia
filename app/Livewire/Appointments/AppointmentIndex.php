<?php

namespace App\Livewire\Appointments;

use App\Actions\Appointments\SaveAppointment;
use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\AuditLog;
use App\Services\Screening\FollowupTracker;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Appointments & follow-up')]
class AppointmentIndex extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;

    #[Url]
    public string $tab = 'upcoming';

    public ?int $editingId = null;

    public string $type = '';

    public string $provider = '';

    public string $location = '';

    public string $scheduled_at = '';

    public string $status = 'scheduled';

    public string $notes = '';

    public string $outcome_notes = '';

    public ?int $assessment_id = null;

    public ?int $guideFor = null;

    /**
     * Only the parent manages appointments.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());

        if (request()->filled('type') && AppointmentType::tryFrom((string) request()->query('type'))) {
            $this->create((string) request()->query('type'), request()->integer('assessment') ?: null);
        }
    }

    /**
     * Open the form for a new appointment, optionally pre-filled.
     */
    public function create(?string $type = null, ?int $assessmentId = null): void
    {
        $this->resetForm();
        $this->type = $type ?? '';
        $this->assessment_id = $assessmentId;
        $this->scheduled_at = now()->addWeek()->setTime(9, 0)->format('Y-m-d\TH:i');

        Flux::modal('appointment-form')->show();
    }

    /**
     * Open the form for an existing appointment.
     */
    public function edit(int $appointmentId): void
    {
        $appointment = $this->linkedChild()->appointments()->findOrFail($appointmentId);

        $this->resetValidation();
        $this->editingId = $appointment->id;
        $this->type = $appointment->type->value;
        $this->provider = $appointment->provider ?? '';
        $this->location = $appointment->location ?? '';
        $this->scheduled_at = $appointment->scheduled_at->format('Y-m-d\TH:i');
        $this->status = $appointment->status->value;
        $this->notes = $appointment->notes ?? '';
        $this->outcome_notes = $appointment->outcome_notes ?? '';
        $this->assessment_id = $appointment->assessment_id;

        Flux::modal('appointment-form')->show();
    }

    /**
     * Save the appointment.
     */
    public function save(SaveAppointment $saveAppointment): void
    {
        $child = $this->linkedChild();

        $this->authorize('viewFull', $child);

        $this->validate([
            'type' => ['required', Rule::enum(AppointmentType::class)],
            'provider' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'scheduled_at' => ['required', 'date', 'after:'.$child->date_of_birth->toDateString()],
            'status' => ['required', Rule::enum(AppointmentStatus::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'outcome_notes' => ['nullable', 'string', 'max:2000'],
            'assessment_id' => ['nullable', 'integer'],
        ]);

        $appointment = $this->editingId ? $child->appointments()->findOrFail($this->editingId) : null;

        $saveAppointment->handle($this->user(), $child, [
            'type' => $this->type,
            'scheduled_at' => $this->scheduled_at,
            'status' => $this->status,
            'provider' => $this->provider ?: null,
            'location' => $this->location ?: null,
            'notes' => $this->notes ?: null,
            'outcome_notes' => $this->outcome_notes ?: null,
            'assessment_id' => $this->assessment_id ?: null,
        ], $appointment);

        Flux::modal('appointment-form')->close();
        $this->celebrate(__('Appointment saved. You will get a reminder before it.'));
        $this->resetForm();
    }

    /**
     * Quickly mark an appointment as attended, missed or cancelled.
     */
    public function setStatus(int $appointmentId, string $status): void
    {
        $child = $this->linkedChild();

        $this->authorize('viewFull', $child);

        $newStatus = AppointmentStatus::from($status);
        $appointment = $child->appointments()->findOrFail($appointmentId);
        $appointment->update(['status' => $newStatus]);

        AuditLog::record('appointment.status_changed', $appointment, $child->id, ['status' => $newStatus->value]);

        Flux::toast(text: __('Marked as :status.', ['status' => mb_strtolower($newStatus->label())]));
    }

    /**
     * Delete an appointment.
     */
    public function delete(int $appointmentId): void
    {
        $child = $this->linkedChild();

        $this->authorize('viewFull', $child);

        $appointment = $child->appointments()->findOrFail($appointmentId);
        AuditLog::record('appointment.deleted', $appointment, $child->id);
        $appointment->delete();

        Flux::toast(text: __('Appointment deleted.'));
    }

    /**
     * Show or hide the preparation guide for an appointment.
     */
    public function toggleGuide(int $appointmentId): void
    {
        $this->guideFor = $this->guideFor === $appointmentId ? null : $appointmentId;
    }

    /**
     * Clear the form fields.
     */
    private function resetForm(): void
    {
        $this->reset('editingId', 'type', 'provider', 'location', 'scheduled_at', 'notes', 'outcome_notes', 'assessment_id');
        $this->status = AppointmentStatus::Scheduled->value;
        $this->resetValidation();
    }

    /**
     * Render the component.
     */
    public function render(FollowupTracker $tracker): View
    {
        $child = $this->linkedChild();

        $upcoming = $child->appointments()->with('assessment')->scheduled()->where('scheduled_at', '>=', now())->oldest('scheduled_at')->get();
        $needsUpdate = $child->appointments()->with('assessment')->scheduled()->where('scheduled_at', '<', now())->oldest('scheduled_at')->get();
        $past = $child->appointments()->with('assessment')->where('status', '!=', AppointmentStatus::Scheduled)->latest('scheduled_at')->get();

        $assessments = $child->assessments()->completed()->with('followupResult')->latest('completed_at')->get();

        return view('livewire.appointments.appointment-index', [
            'child' => $child,
            'upcoming' => $upcoming,
            'needsUpdate' => $needsUpdate,
            'past' => $past,
            'pathways' => $assessments->take(3)->map(fn ($assessment) => ['assessment' => $assessment, 'status' => $tracker->statusFor($assessment)]),
            'assessments' => $assessments,
            'types' => AppointmentType::cases(),
            'statuses' => AppointmentStatus::cases(),
            'formType' => AppointmentType::tryFrom($this->type),
        ]);
    }
}
