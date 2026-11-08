<?php

namespace App\Enums;

enum FollowupItemResult: string
{
    case Pass = 'pass';
    case Fail = 'fail';

    /**
     * Get the label used on the M-CHAT-R/F Follow-Up scoring sheet (Bahasa Melayu).
     */
    public function label(): string
    {
        return match ($this) {
            self::Pass => 'LULUS',
            self::Fail => 'GAGAL',
        };
    }

    /**
     * Get the English description of the result.
     */
    public function description(): string
    {
        return match ($this) {
            self::Pass => __('Pass'),
            self::Fail => __('Fail'),
        };
    }
}
