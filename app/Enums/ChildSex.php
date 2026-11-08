<?php

namespace App\Enums;

enum ChildSex: string
{
    case Male = 'male';
    case Female = 'female';

    /**
     * Get the human readable label for the sex.
     */
    public function label(): string
    {
        return match ($this) {
            self::Male => __('Male'),
            self::Female => __('Female'),
        };
    }
}
