<?php

namespace App\Actions\Screening;

use App\Enums\AnswerValue;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use Illuminate\Validation\ValidationException;

class SaveScreeningAnswer
{
    /**
     * Save (or change) the answer to one item of a draft screening.
     *
     * The answer is only stored here; it is scored when the screening is submitted.
     *
     * @throws ValidationException
     */
    public function handle(Assessment $assessment, int $checklistItemId, AnswerValue $answer): AssessmentResponse
    {
        if ($assessment->isCompleted()) {
            throw ValidationException::withMessages(['answers' => __('This screening has already been submitted.')]);
        }

        $item = $assessment->instrumentVersion->items()->findOrFail($checklistItemId);

        return AssessmentResponse::query()->updateOrCreate(
            ['assessment_id' => $assessment->id, 'checklist_item_id' => $item->id],
            ['answer' => $answer, 'is_risk' => null],
        );
    }
}
