<?php

namespace App\Enums;

/**
 * How a screening instrument's questions are answered.
 */
enum ResponseFormat: string
{
    /**
     * Yes or no (M-CHAT-R).
     */
    case YesNo = 'yes_no';

    /**
     * Four-point agreement scale (AQ-Child).
     */
    case Likert4 = 'likert_4';

    /**
     * The answer options for this format, in the instrument's order.
     *
     * @return array<int, AnswerValue|LikertAnswer>
     */
    public function options(): array
    {
        return match ($this) {
            self::YesNo => AnswerValue::cases(),
            self::Likert4 => LikertAnswer::cases(),
        };
    }

    /**
     * Turn a submitted value into the matching answer, or null when it is not an option.
     */
    public function parse(string $value): AnswerValue|LikertAnswer|null
    {
        return match ($this) {
            self::YesNo => AnswerValue::tryFrom($value),
            self::Likert4 => LikertAnswer::tryFrom($value),
        };
    }
}
