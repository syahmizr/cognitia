<?php

namespace App\Enums;

/**
 * The two stages of the M-CHAT-R/F: the parent questionnaire and the Follow-Up interview.
 */
enum RuleStage: string
{
    case Screening = 'screening';
    case Followup = 'followup';

    /**
     * Get the human readable label for the stage.
     */
    public function label(): string
    {
        return match ($this) {
            self::Screening => __('Stage 1: M-CHAT-R questionnaire'),
            self::Followup => __('Stage 2: Follow-Up interview'),
        };
    }

    /**
     * Get the facts that rules in this stage may reference.
     *
     * @return array<int, FactKey>
     */
    public function facts(): array
    {
        return match ($this) {
            self::Screening => [FactKey::TotalScore, FactKey::ChildAgeMonths],
            self::Followup => [FactKey::FollowupFailCount],
        };
    }
}
