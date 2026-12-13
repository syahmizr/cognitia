<?php

namespace App\Models;

use App\Enums\AnswerValue;
use App\Enums\LikertAnswer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * One answer. M-CHAT-R answers are stored in `answer` (yes/no) and AQ-Child answers in
 * `likert_answer`; `item_score` holds the AQ-Child item score once the screening is submitted.
 *
 * @property int $id
 * @property int $assessment_id
 * @property int $checklist_item_id
 * @property AnswerValue|null $answer
 * @property LikertAnswer|null $likert_answer
 * @property bool|null $is_risk
 * @property int|null $item_score
 * @property-read Assessment $assessment
 * @property-read ChecklistItem $checklistItem
 */
#[Fillable(['assessment_id', 'checklist_item_id', 'answer', 'likert_answer', 'is_risk', 'item_score'])]
class AssessmentResponse extends Model
{
    /**
     * Responses of a submitted assessment are frozen.
     */
    protected static function booted(): void
    {
        $guard = function (AssessmentResponse $response): void {
            if ($response->assessment->isCompleted()) {
                throw new LogicException('Responses of a completed assessment cannot be changed.');
            }
        };

        static::updating($guard);
        static::deleting($guard);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answer' => AnswerValue::class,
            'likert_answer' => LikertAnswer::class,
            'is_risk' => 'boolean',
        ];
    }

    /**
     * The given answer, whichever format the instrument uses.
     */
    public function value(): AnswerValue|LikertAnswer|null
    {
        return $this->likert_answer ?? $this->answer;
    }

    /**
     * The answer as worded in the questionnaire's language.
     */
    public function labelIn(string $language): string
    {
        $value = $this->value();

        return match (true) {
            $value instanceof AnswerValue => $value->labelIn($language),
            $value instanceof LikertAnswer => $value->labelIn($language),
            default => '',
        };
    }

    /**
     * Get the assessment the response belongs to.
     *
     * @return BelongsTo<Assessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /**
     * Get the checklist item that was answered.
     *
     * @return BelongsTo<ChecklistItem, $this>
     */
    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(ChecklistItem::class);
    }
}
