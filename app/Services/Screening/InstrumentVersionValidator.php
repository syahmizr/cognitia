<?php

namespace App\Services\Screening;

use App\Enums\ResponseFormat;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use App\Support\AqChild;
use App\Support\Mchat;

/**
 * Checks that an instrument version is complete and consistent before it can be activated.
 * Returns every problem found, so the administrator sees them all at once.
 */
class InstrumentVersionValidator
{
    /**
     * List the problems that block activation; an empty list means the version is valid.
     *
     * @return list<string>
     */
    public function problems(InstrumentVersion $version): array
    {
        $items = $version->items()->get();
        $expectedCount = $version->code === InstrumentVersion::AQ_CHILD ? AqChild::ITEM_COUNT : Mchat::ITEM_COUNT;
        $problems = [];

        if ($items->pluck('item_number')->sort()->values()->all() !== range(1, $expectedCount)) {
            $problems[] = __('The instrument must contain items 1 to :count exactly once, in order.', ['count' => $expectedCount]);
        }

        if ($items->contains(fn (ChecklistItem $item): bool => trim($item->question_text) === '')) {
            $problems[] = __('Every item needs its question text.');
        }

        $originalNumbers = $items->map(fn (ChecklistItem $item): int => $item->originalNumber());

        if ($originalNumbers->duplicates()->isNotEmpty()) {
            $problems[] = __('Two items share the same original item number: :numbers.', ['numbers' => $originalNumbers->duplicates()->unique()->implode(', ')]);
        }

        if ($originalNumbers->values()->all() !== $originalNumbers->sort()->values()->all()) {
            $problems[] = __('The items are not in the original instrument order.');
        }

        if ($version->min_age_months > $version->max_age_months) {
            $problems[] = __('The minimum age is higher than the maximum age.');
        }

        if ($version->response_format === ResponseFormat::Likert4) {
            $missingDirection = $items->whereNull('scoring_direction')->pluck('item_number');

            if ($missingDirection->isNotEmpty()) {
                $problems[] = __('Scoring direction is missing for :count items (:items). Enter it from the confirmed scoring key.', [
                    'count' => $missingDirection->count(),
                    'items' => $missingDirection->implode(', '),
                ]);
            }

            if ($version->cutOffScore() === null || ! isset($version->scoring_config['max_score'])) {
                $problems[] = __('The cut-off score and maximum score must be configured.');
            } elseif ($version->cutOffScore() > (int) $version->scoring_config['max_score']) {
                $problems[] = __('The cut-off score is higher than the maximum score.');
            }

            if ($version->code === InstrumentVersion::AQ_CHILD) {
                $excluded = $originalNumbers->intersect(AqChild::EXCLUDED_ITEMS);

                if ($excluded->isNotEmpty()) {
                    $problems[] = __('Items :items were removed in the validated version and must not be included.', ['items' => $excluded->implode(', ')]);
                }
            }
        } elseif ($items->whereNull('risk_answer')->isNotEmpty()) {
            $problems[] = __('Every yes/no item needs its risk answer.');
        }

        return $problems;
    }
}
