<?php

namespace App\Services\Screening;

use App\Enums\LikertAnswer;
use App\Models\ChecklistItem;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Scores a four-point agreement questionnaire (the AQ-Child): each answer scores 0 to 3
 * according to the item's configured scoring direction, and the total is their sum.
 * Interpretation against a cut-off is done by the caller from the version's settings.
 */
class LikertScorer
{
    /**
     * Score a complete set of answers.
     *
     * @param  Collection<int, ChecklistItem>  $items
     * @param  array<int, LikertAnswer>  $answersByItemId
     *
     * @throws InvalidArgumentException When an item is unanswered or has no scoring direction.
     */
    public function score(Collection $items, array $answersByItemId): LikertScoreResult
    {
        $scoreByItemId = [];

        foreach ($items as $item) {
            $answer = $answersByItemId[$item->id] ?? null;

            if (! $answer instanceof LikertAnswer) {
                throw new InvalidArgumentException("Item {$item->item_number} has not been answered.");
            }

            if ($item->scoring_direction === null) {
                throw new InvalidArgumentException("Item {$item->item_number} has no scoring direction.");
            }

            $scoreByItemId[$item->id] = $item->scoring_direction->score($answer);
        }

        return new LikertScoreResult(array_sum($scoreByItemId), $scoreByItemId);
    }
}
