<?php

namespace App\Models;

use App\Enums\AnswerValue;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $assessment_id
 * @property int $checklist_item_id
 * @property AnswerValue $answer
 * @property bool $is_risk
 * @property-read ChecklistItem $checklistItem
 */
#[Fillable(['assessment_id', 'checklist_item_id', 'answer', 'is_risk'])]
class AssessmentResponse extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answer' => AnswerValue::class,
            'is_risk' => 'boolean',
        ];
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
