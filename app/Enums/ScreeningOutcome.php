<?php

namespace App\Enums;

enum ScreeningOutcome: string
{
    case NoFurtherAction = 'no_further_action';
    case RescreenAfter24Months = 'rescreen_after_24_months';
    case FollowupRequired = 'followup_required';
    case Refer = 'refer';
    case ScreenNegative = 'screen_negative';
    case ScreenPositive = 'screen_positive';

    /**
     * Get the human readable label for the outcome.
     */
    public function label(): string
    {
        return match ($this) {
            self::NoFurtherAction => __('No further action required'),
            self::RescreenAfter24Months => __('Rescreen after 24 months of age'),
            self::FollowupRequired => __('Follow-Up interview required'),
            self::Refer => __('Refer for diagnostic evaluation'),
            self::ScreenNegative => __('Screen negative after Follow-Up'),
            self::ScreenPositive => __('Screen positive after Follow-Up: refer for evaluation'),
        };
    }

    /**
     * Determine whether the outcome advises referral to a professional.
     */
    public function isReferral(): bool
    {
        return in_array($this, [self::Refer, self::ScreenPositive], true);
    }
}
