<?php

namespace App\Enums;

/**
 * How a listing was checked. Shown on every listing so families know how far to rely on it.
 */
enum ProviderVerification: string
{
    case OfficialDataset = 'official_dataset';
    case VerifiedOnRegister = 'verified_on_register';
    case CommunityUnverified = 'community_unverified';

    /**
     * Get the human readable label for the verification state.
     */
    public function label(): string
    {
        return match ($this) {
            self::OfficialDataset => __('Official MoH dataset'),
            self::VerifiedOnRegister => __('Checked on an official register'),
            self::CommunityUnverified => __('Community listing: not verified'),
        };
    }

    /**
     * The status dot tone used for the label (low = green, med = amber).
     */
    public function tone(): string
    {
        return match ($this) {
            self::OfficialDataset, self::VerifiedOnRegister => 'low',
            self::CommunityUnverified => 'med',
        };
    }
}
