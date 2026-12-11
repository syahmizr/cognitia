<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use Database\Factories\ObservationReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use LogicException;

/**
 * @property int $id
 * @property int $child_profile_id
 * @property int|null $child_member_id
 * @property int|null $observer_user_id
 * @property ChildMemberRole $observer_role
 * @property string $observer_name
 * @property string|null $relationship_label
 * @property Carbon $observed_on
 * @property ObservationEnvironment $environment
 * @property string|null $environment_detail
 * @property string|null $content
 * @property string|null $voice_note_path
 * @property string|null $voice_note_mime
 * @property int|null $voice_note_seconds
 * @property int|null $supersedes_id
 * @property Carbon $submitted_at
 * @property-read ChildProfile $child
 * @property-read ObservationReport|null $supersedes
 */
#[Fillable([
    'child_profile_id',
    'child_member_id',
    'observer_user_id',
    'observer_role',
    'observer_name',
    'relationship_label',
    'observed_on',
    'environment',
    'environment_detail',
    'content',
    'voice_note_path',
    'voice_note_mime',
    'voice_note_seconds',
    'supersedes_id',
    'submitted_at',
])]
class ObservationReport extends Model
{
    /** @use HasFactory<ObservationReportFactory> */
    use HasFactory;

    /**
     * Submitted observations are append-only records and may never be modified.
     */
    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Submitted observation reports cannot be modified. Submit an amendment instead.');
        });

        // A report's voice note goes with it.
        static::deleted(function (ObservationReport $report): void {
            if ($report->voice_note_path !== null) {
                Storage::disk(self::VOICE_NOTE_DISK)->delete($report->voice_note_path);
            }
        });
    }

    /**
     * Voice notes are kept on the private disk and only ever streamed through an authorised route.
     */
    public const VOICE_NOTE_DISK = 'local';

    /**
     * Whether the report has a voice note.
     */
    public function hasVoiceNote(): bool
    {
        return $this->voice_note_path !== null;
    }

    /**
     * The voice note length as minutes and seconds, such as 1:05.
     */
    public function voiceNoteLength(): string
    {
        $seconds = (int) $this->voice_note_seconds;

        return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'observer_role' => ChildMemberRole::class,
            'observed_on' => 'date',
            'environment' => ObservationEnvironment::class,
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the child the observation is about.
     *
     * @return BelongsTo<ChildProfile, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_profile_id');
    }

    /**
     * Get the user who submitted the observation.
     *
     * @return BelongsTo<User, $this>
     */
    public function observer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'observer_user_id');
    }

    /**
     * Get the report this report amends.
     *
     * @return BelongsTo<ObservationReport, $this>
     */
    public function supersedes(): BelongsTo
    {
        return $this->belongsTo(ObservationReport::class, 'supersedes_id');
    }

    /**
     * Get the answers to the structured observation prompts.
     *
     * @return HasMany<ObservationResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ObservationResponse::class)->orderBy('id');
    }

    /**
     * Get the amendments submitted for this report.
     *
     * @return HasMany<ObservationReport, $this>
     */
    public function amendments(): HasMany
    {
        return $this->hasMany(ObservationReport::class, 'supersedes_id');
    }
}
