<?php

namespace App\Enums;

/**
 * Which end of the four-point scale scores highest for an AQ-Child item. Set per item from
 * the instrument's scoring key; never inferred by Cognitia.
 */
enum ScoringDirection: string
{
    /**
     * "Definitely agree" scores 3 and "definitely disagree" scores 0.
     */
    case Agree = 'agree';

    /**
     * "Definitely disagree" scores 3 and "definitely agree" scores 0.
     */
    case Disagree = 'disagree';

    /**
     * The 0 to 3 score of an answer for an item keyed in this direction.
     */
    public function score(LikertAnswer $answer): int
    {
        return match ($this) {
            self::Agree => 3 - $answer->position(),
            self::Disagree => $answer->position(),
        };
    }

    /**
     * A short label for the administrator.
     */
    public function label(): string
    {
        return match ($this) {
            self::Agree => __('Agree scores high'),
            self::Disagree => __('Disagree scores high'),
        };
    }
}
