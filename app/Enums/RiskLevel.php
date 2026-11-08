<?php

namespace App\Enums;

enum RiskLevel: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    /**
     * Get the human readable label for the risk level.
     */
    public function label(): string
    {
        return match ($this) {
            self::Low => __('Low risk'),
            self::Medium => __('Medium risk'),
            self::High => __('High risk'),
        };
    }

    /**
     * Get the Flux badge colour for the risk level.
     */
    public function color(): string
    {
        return match ($this) {
            self::Low => 'green',
            self::Medium => 'amber',
            self::High => 'red',
        };
    }
}
