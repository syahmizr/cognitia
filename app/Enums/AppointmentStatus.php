<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Scheduled = 'scheduled';
    case Attended = 'attended';
    case Missed = 'missed';
    case Cancelled = 'cancelled';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Scheduled => __('Scheduled'),
            self::Attended => __('Attended'),
            self::Missed => __('Missed'),
            self::Cancelled => __('Cancelled'),
        };
    }

    /**
     * Get the Flux badge colour for the status.
     */
    public function color(): string
    {
        return match ($this) {
            self::Scheduled => 'blue',
            self::Attended => 'green',
            self::Missed => 'amber',
            self::Cancelled => 'zinc',
        };
    }
}
