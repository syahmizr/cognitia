<?php

namespace App\Enums;

/**
 * What Cognitia is allowed to do with a data source.
 */
enum SourcePermission: string
{
    case OpenData = 'open_data';
    case PermissionGranted = 'permission_granted';
    case LinkOnly = 'link_only';

    /**
     * Get the human readable label for the permission.
     */
    public function label(): string
    {
        return match ($this) {
            self::OpenData => __('Open data (attribution required)'),
            self::PermissionGranted => __('Written permission granted'),
            self::LinkOnly => __('Link only: no data copied'),
        };
    }

    /**
     * Whether listings may be stored from this source.
     */
    public function allowsListings(): bool
    {
        return $this !== self::LinkOnly;
    }
}
