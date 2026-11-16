<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A professional appointment recorded by the parent for follow-up management.
 *
 * @property int $id
 * @property int $child_profile_id
 * @property int|null $assessment_id
 * @property int|null $created_by_user_id
 * @property AppointmentType $type
 * @property string|null $provider
 * @property string|null $location
 * @property Carbon $scheduled_at
 * @property AppointmentStatus $status
 * @property string|null $notes
 * @property string|null $outcome_notes
 * @property Carbon|null $reminder_sent_at
 * @property Carbon|null $created_at
 * @property-read ChildProfile $child
 * @property-read Assessment|null $assessment
 */
#[Fillable([
    'child_profile_id',
    'assessment_id',
    'created_by_user_id',
    'type',
    'provider',
    'location',
    'scheduled_at',
    'status',
    'notes',
    'outcome_notes',
    'reminder_sent_at',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AppointmentType::class,
            'status' => AppointmentStatus::class,
            'scheduled_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    /**
     * Scope the query to appointments that are still scheduled.
     *
     * @param  Builder<Appointment>  $query
     */
    #[Scope]
    protected function scheduled(Builder $query): void
    {
        $query->where('status', AppointmentStatus::Scheduled);
    }

    /**
     * Determine whether the appointment is still scheduled but its date has passed.
     */
    public function needsStatusUpdate(): bool
    {
        return $this->status === AppointmentStatus::Scheduled && $this->scheduled_at->isPast();
    }

    /**
     * Get the child the appointment is for.
     *
     * @return BelongsTo<ChildProfile, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_profile_id');
    }

    /**
     * Get the screening the appointment follows up, if any.
     *
     * @return BelongsTo<Assessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /**
     * Get the user who recorded the appointment.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
