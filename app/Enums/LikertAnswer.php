<?php

namespace App\Enums;

/**
 * The four AQ-Child response options, in the order printed on the supplied Malay form.
 */
enum LikertAnswer: string
{
    case DefinitelyAgree = 'definitely_agree';
    case SlightlyAgree = 'slightly_agree';
    case SlightlyDisagree = 'slightly_disagree';
    case DefinitelyDisagree = 'definitely_disagree';

    /**
     * The response label exactly as printed on the Malay AQ-Child form. It is instrument
     * content, so it is not translated with the interface.
     */
    public function label(): string
    {
        return match ($this) {
            self::DefinitelyAgree => 'Sangat Setuju',
            self::SlightlyAgree => 'Setuju',
            self::SlightlyDisagree => 'Tidak Setuju',
            self::DefinitelyDisagree => 'Sangat Tidak Setuju',
        };
    }

    /**
     * The response label as printed on the AQ-Child form in the given questionnaire language
     * ("ms" or "en"), which can differ from the interface language.
     */
    public function labelIn(string $language): string
    {
        if ($language !== 'en') {
            return $this->label();
        }

        return match ($this) {
            self::DefinitelyAgree => 'Definitely Agree',
            self::SlightlyAgree => 'Slightly Agree',
            self::SlightlyDisagree => 'Slightly Disagree',
            self::DefinitelyDisagree => 'Definitely Disagree',
        };
    }

    /**
     * The position on the scale, from 0 (definitely agree) to 3 (definitely disagree).
     */
    public function position(): int
    {
        return match ($this) {
            self::DefinitelyAgree => 0,
            self::SlightlyAgree => 1,
            self::SlightlyDisagree => 2,
            self::DefinitelyDisagree => 3,
        };
    }
}
