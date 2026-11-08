<?php

namespace App\Models;

use App\Enums\ScreeningOutcome;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * The recorded result of the M-CHAT-R/F Follow-Up interview for one assessment.
 *
 * @property int $id
 * @property int $assessment_id
 * @property int|null $recorded_by_user_id
 * @property string|null $interviewer_name
 * @property Carbon $interviewed_on
 * @property int $fail_count
 * @property ScreeningOutcome $outcome
 * @property int $rule_id
 * @property int $recommendation_id
 * @property array{recommendation: array{title: string, explanation: string, recommendation_text: string}, fired_rules: array<int, array{code: string, name: string, statement: string, explanation: string, source_reference: string|null}>, failed_items: array<int, int>} $result_snapshot
 * @property Carbon|null $created_at
 * @property-read Assessment $assessment
 */
#[Fillable([
    'assessment_id',
    'recorded_by_user_id',
    'interviewer_name',
    'interviewed_on',
    'fail_count',
    'outcome',
    'rule_id',
    'recommendation_id',
    'result_snapshot',
])]
class FollowupResult extends Model
{
    /**
     * Recorded Follow-Up results are historical records and may never be modified.
     */
    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Recorded Follow-Up results cannot be modified.');
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'interviewed_on' => 'date',
            'outcome' => ScreeningOutcome::class,
            'result_snapshot' => 'array',
        ];
    }

    /**
     * Get the assessment the Follow-Up belongs to.
     *
     * @return BelongsTo<Assessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /**
     * Get the user who recorded the results.
     *
     * @return BelongsTo<User, $this>
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }

    /**
     * Get the PASS/FAIL result of each followed-up item.
     *
     * @return HasMany<FollowupItemResult, $this>
     */
    public function itemResults(): HasMany
    {
        return $this->hasMany(FollowupItemResult::class);
    }
}
