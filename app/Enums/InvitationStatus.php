<?php

namespace App\Enums;

enum InvitationStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Revoked = 'revoked';
    case Expired = 'expired';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => __('Pending'),
            self::Accepted => __('Accepted'),
            self::Revoked => __('Revoked'),
            self::Expired => __('Expired'),
        };
    }

    /**
     * Get the Flux badge colour for the status.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Accepted => 'green',
            self::Revoked, self::Expired => 'zinc',
        };
    }

    /**
     * Get the Heroicon shown beside the status, so it is never conveyed by colour alone.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'clock',
            self::Accepted => 'check-circle',
            self::Revoked => 'x-circle',
            self::Expired => 'calendar',
        };
    }
}
