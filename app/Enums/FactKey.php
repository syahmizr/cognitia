<?php

namespace App\Enums;

/**
 * The whitelisted facts that IF-THEN rule conditions may reference.
 */
enum FactKey: string
{
    case ChildAgeMonths = 'child_age_months';
    case TotalScore = 'total_score';
    case FollowupFailCount = 'followup_fail_count';

    /**
     * Get the human readable label for the fact.
     */
    public function label(): string
    {
        return match ($this) {
            self::ChildAgeMonths => __('Child age (months)'),
            self::TotalScore => __('M-CHAT-R total score'),
            self::FollowupFailCount => __('Follow-Up items failed'),
        };
    }

    /**
     * Get the finite domain of values the fact can take.
     *
     * The Follow-Up is administered only for medium-risk results (3–7 at-risk items),
     * so at most seven items can be failed in the Follow-Up.
     *
     * @return array{0: int, 1: int}
     */
    public function domain(): array
    {
        return match ($this) {
            self::ChildAgeMonths => [16, 30],
            self::TotalScore => [0, 20],
            self::FollowupFailCount => [0, 7],
        };
    }
}
