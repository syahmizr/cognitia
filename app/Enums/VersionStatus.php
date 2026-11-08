<?php

namespace App\Enums;

enum VersionStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Retired = 'retired';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::Active => __('Active'),
            self::Retired => __('Retired'),
        };
    }

    /**
     * Get the Flux badge colour for the status.
     */
    public function color(): string
    {
        return match ($this) {
            self::Draft => 'amber',
            self::Active => 'green',
            self::Retired => 'zinc',
        };
    }
}
