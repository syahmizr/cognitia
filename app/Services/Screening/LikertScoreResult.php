<?php

namespace App\Services\Screening;

/**
 * The outcome of scoring a four-point agreement questionnaire.
 */
final readonly class LikertScoreResult
{
    /**
     * @param  array<int, int>  $scoreByItemId  The 0 to 3 score of each item, keyed by checklist item id.
     */
    public function __construct(
        public int $totalScore,
        public array $scoreByItemId,
    ) {}
}
