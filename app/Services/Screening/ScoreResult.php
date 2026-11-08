<?php

namespace App\Services\Screening;

/**
 * The outcome of applying the official M-CHAT-R scoring algorithm.
 */
final readonly class ScoreResult
{
    /**
     * @param  array<int, bool>  $riskByItemId  Whether each answered item (keyed by item id) indicates risk.
     * @param  array<int, int>  $failedItemNumbers  The item numbers whose answer indicates risk.
     */
    public function __construct(
        public int $totalScore,
        public array $riskByItemId,
        public array $failedItemNumbers,
    ) {}
}
