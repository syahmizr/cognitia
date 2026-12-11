<?php

namespace App\Enums;

/**
 * Where a correction report is in the administrator's review.
 */
enum CorrectionStatus: string
{
    case Pending = 'pending';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => __('Waiting for review'),
            self::Resolved => __('Listing updated'),
            self::Dismissed => __('No change needed'),
        };
    }

    /**
     * The status dot colour (none for a dismissed report).
     */
    public function tone(): ?string
    {
        return match ($this) {
            self::Pending => 'med',
            self::Resolved => 'low',
            self::Dismissed => null,
        };
    }
}
