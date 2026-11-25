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

    /**
     * The answer as worded in the given questionnaire language ("ms" or "en"), which can
     * differ from the interface language.
     */
    public function labelIn(string $language): string
    {
        if ($language !== 'en') {
            return $this->label();
        }

        return match ($this) {
            self::Yes => 'Yes',
            self::No => 'No',
        };
    }
}
