<?php

namespace App\Enums;

enum AssessmentStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::InProgress => __('In progress'),
            self::Completed => __('Completed'),
        };
    }
}
