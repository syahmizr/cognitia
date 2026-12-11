<?php

namespace App\Enums;

/**
 * What a family says is wrong with a directory listing.
 */
enum CorrectionIssue: string
{
    case Address = 'address';
    case Phone = 'phone';
    case Closed = 'closed';
    case Services = 'services';
    case Outdated = 'outdated';
    case Other = 'other';

    /**
     * Get the human readable label for the issue.
     */
    public function label(): string
    {
        return match ($this) {
            self::Address => __('The address is wrong'),
            self::Phone => __('The phone number is wrong'),
            self::Closed => __('The place has closed'),
            self::Services => __('The services listed are wrong'),
            self::Outdated => __('Other information is out of date'),
            self::Other => __('Something else'),
        };
    }
}
