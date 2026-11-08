<?php

namespace App\Enums;

/**
 * The whitelisted facts that IF-THEN rule conditions may reference.
 */
enum FactKey: string
{
    case ChildAgeMonths = 'child_age_months';
    case TotalScore = 'total_score';

    /**
     * Get the human readable label for the fact.
     */
    public function label(): string
    {
        return match ($this) {
            self::ChildAgeMonths => __('Child age (months)'),
            self::TotalScore => __('M-CHAT-R total score'),
        };
    }

    /**
     * Get the finite domain of values the fact can take.
     *
     * @return array{0: int, 1: int}
     */
    public function domain(): array
    {
        return match ($this) {
            self::ChildAgeMonths => [16, 30],
            self::TotalScore => [0, 20],
        };
    }
}
