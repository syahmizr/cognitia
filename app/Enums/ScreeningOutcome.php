<?php

namespace App\Enums;

enum ScreeningOutcome: string
{
    case NoFurtherAction = 'no_further_action';
    case RescreenAfter24Months = 'rescreen_after_24_months';
    case FollowupRequired = 'followup_required';
    case Refer = 'refer';

    /**
     * Get the human readable label for the outcome.
     */
    public function label(): string
    {
        return match ($this) {
            self::NoFurtherAction => __('No further action required'),
            self::RescreenAfter24Months => __('Rescreen after 24 months of age'),
            self::FollowupRequired => __('Follow-up interview required'),
            self::Refer => __('Refer for diagnostic evaluation'),
        };
    }
}
