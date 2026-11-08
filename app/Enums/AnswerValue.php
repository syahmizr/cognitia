<?php

namespace App\Enums;

enum AnswerValue: string
{
    case Yes = 'yes';
    case No = 'no';

    /**
     * Get the label shown to the respondent (Bahasa Melayu instrument).
     */
    public function label(): string
    {
        return match ($this) {
            self::Yes => 'Ya',
            self::No => 'Tidak',
        };
    }
}
