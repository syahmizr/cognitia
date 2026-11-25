<?php

namespace App\Actions\Screening;

use App\Enums\AnswerValue;
use App\Enums\LikertAnswer;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use Illuminate\Validation\ValidationException;

class SaveScreeningAnswer
{
    /**
     * Save (or change) the answer to one item of a draft screening.
     *
     * The answer is only stored here; it is scored when the screening is submitted. The
     * answer must match the instrument's response format.
     *
     * @throws ValidationException
     */
    public function handle(Assessment $assessment, int $checklistItemId, AnswerValue|LikertAnswer $answer): AssessmentResponse
    {
        if ($assessment->isCompleted()) {
            throw ValidationException::withMessages(['answers' => __('This screening has already been submitted.')]);
        }

        $instrument = $assessment->instrumentVersion;

        if ($instrument->usesLikert() !== ($answer instanceof LikertAnswer)) {
            throw ValidationException::withMessages(['answers' => __('That answer does not belong to this questionnaire.')]);
        }

        $item = $instrument->items()->findOrFail($checklistItemId);

        return AssessmentResponse::query()->updateOrCreate(
            ['assessment_id' => $assessment->id, 'checklist_item_id' => $item->id],
            $answer instanceof LikertAnswer
                ? ['likert_answer' => $answer, 'answer' => null, 'is_risk' => null, 'item_score' => null]
                : ['answer' => $answer, 'likert_answer' => null, 'is_risk' => null],
        );
    }
}
