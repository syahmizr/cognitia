<?php

use App\Enums\LikertAnswer;
use App\Support\AqChild;
use App\Support\Mchat;

/**
 * The expected score of every retained AQ-Child item for every answer, transcribed row by row
 * from the original ARC scoring key ("The Child Autism Spectrum Quotient (AQ), Ages 4-11:
 * Scoring Key", © MRC-BA/SBC/SJW/CLA Feb 2008), in the order definitely agree, slightly
 * agree, slightly disagree, definitely disagree. Kept separate from the implementation so a
 * wrong direction in AqChild is caught.
 *
 * @return array<int, array{0: int, 1: int, 2: int, 3: int}>
 */
function arcScoringKeyRows(): array
{
    $a = [3, 2, 1, 0];
    $b = [0, 1, 2, 3];

    return [
        1 => $b, 2 => $a, 3 => $b, 4 => $a, 5 => $a, 6 => $a, 7 => $a, 8 => $b,
        10 => $b, 11 => $b, 12 => $a, 14 => $b, 15 => $b, 16 => $a, 17 => $b, 18 => $a,
        19 => $a, 20 => $a, 22 => $a, 25 => $b, 26 => $a, 27 => $b, 28 => $b, 31 => $b,
        32 => $b, 33 => $a, 34 => $b, 35 => $a, 36 => $b, 37 => $b, 38 => $b, 39 => $a,
        40 => $b, 41 => $a, 42 => $a, 44 => $b, 45 => $a, 46 => $a, 47 => $b, 48 => $b,
        50 => $b,
    ];
}

test('the key covers exactly the 41 retained items, each with one direction', function () {
    $directions = AqChild::scoringDirections();

    expect(array_keys($directions))->toEqualCanonicalizing(array_keys(AqChild::items()))
        ->and($directions)->toHaveCount(41)
        ->and(array_intersect(AqChild::AGREE_SCORES_HIGH, AqChild::DISAGREE_SCORES_HIGH))->toBeEmpty()
        ->and(array_intersect(array_keys($directions), AqChild::EXCLUDED_ITEMS))->toBeEmpty()
        ->and(AqChild::AGREE_SCORES_HIGH)->toHaveCount(19)
        ->and(AqChild::DISAGREE_SCORES_HIGH)->toHaveCount(22);
});

test('every item scores each of the four answers as in the ARC scoring key', function (int $originalItem) {
    $direction = AqChild::scoringDirections()[$originalItem];

    $scores = array_map(fn (LikertAnswer $answer): int => $direction->score($answer), LikertAnswer::cases());

    expect($scores)->toBe(arcScoringKeyRows()[$originalItem]);
})->with(fn () => array_keys(arcScoringKeyRows()));

test('both scoring-procedure labels fit the assessments column (255 characters)', function () {
    expect(mb_strlen(AqChild::SCORING_ALGORITHM_VERSION))->toBeLessThanOrEqual(255)
        ->and(mb_strlen(Mchat::SCORING_ALGORITHM_VERSION))->toBeLessThanOrEqual(255);
});

test('the 41-item total ranges from 0 to 123', function () {
    $directions = AqChild::scoringDirections();
    $lowest = array_sum(array_map(fn ($direction) => min(array_map(fn (LikertAnswer $answer) => $direction->score($answer), LikertAnswer::cases())), $directions));
    $highest = array_sum(array_map(fn ($direction) => max(array_map(fn (LikertAnswer $answer) => $direction->score($answer), LikertAnswer::cases())), $directions));

    expect([$lowest, $highest])->toBe([0, AqChild::MAX_SCORE])
        ->and(AqChild::MAX_SCORE)->toBe(123)
        ->and(AqChild::CUT_OFF)->toBe(63);
});
