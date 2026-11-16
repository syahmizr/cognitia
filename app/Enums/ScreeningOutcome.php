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
     * Explain the outcome in everyday language for parents.
     *
     * The wording restates the instrument's own interpretation (M-CHAT-R/F pages 2, 3
     * and 6); it adds no clinical criteria.
     */
    public function plainExplanation(): string
    {
        return match ($this) {
            self::NoFurtherAction => __('Your answers did not show the early signs the M-CHAT-R looks for. This is reassuring. Children develop at different rates, so keep watching your child\'s development and mention any concerns at routine health visits.'),
            self::RescreenAfter24Months => __('Your answers did not show the early signs the M-CHAT-R looks for. Because your child is younger than 24 months, the M-CHAT-R recommends screening again after your child turns 24 months.'),
            self::FollowupRequired => __('Some answers suggest your child would benefit from a closer look. This is not a diagnosis. The next step is the Follow-Up: a short interview with a trained professional about the items your child did not pass. Many children who need the Follow-Up do not go on to be diagnosed with ASD.'),
            self::Refer => __('Several answers suggest your child would benefit from a professional evaluation soon. This is not a diagnosis. An early evaluation means that, if your child needs support, it can start sooner.'),
            self::ScreenNegative => __('After the Follow-Up interview, your child screened negative. No further action is needed now. Keep watching your child\'s development, and your child should be screened again at future child health visits.'),
            self::ScreenPositive => __('After the Follow-Up interview, your child screened positive. This is not a diagnosis: many children who screen positive are not diagnosed with ASD, but they may have other developmental needs. A professional evaluation is recommended as soon as possible.'),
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
