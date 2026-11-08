<?php

namespace App\Services\Screening;

use App\Enums\AnswerValue;
use App\Models\ChecklistItem;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Applies the official M-CHAT-R item scoring: an answer scores one point when it
 * equals the item's risk answer ("TIDAK" for most items, "YA" for items 2, 5 and 12).
 *
 * This class performs scoring only. Interpretation of the total score is the
 * responsibility of the rule-based inference engine.
 */
class MchatScorer
{
    /**
     * Score a complete set of answers.
     *
     * @param  Collection<int, ChecklistItem>  $items
     * @param  array<int, AnswerValue>  $answersByItemId
     *
     * @throws InvalidArgumentException When any item is unanswered.
     */
    public function score(Collection $items, array $answersByItemId): ScoreResult
    {
        $riskByItemId = [];
        $failedItemNumbers = [];

        foreach ($items as $item) {
            $answer = $answersByItemId[$item->id] ?? null;

            if (! $answer instanceof AnswerValue) {
                throw new InvalidArgumentException("Item {$item->item_number} has not been answered.");
            }

            $isRisk = $answer === $item->risk_answer;
            $riskByItemId[$item->id] = $isRisk;

            if ($isRisk) {
                $failedItemNumbers[] = $item->item_number;
            }
        }

        return new ScoreResult(count($failedItemNumbers), $riskByItemId, $failedItemNumbers);
    }
}
