<?php

namespace App\Enums;

/**
 * The editorial state of a library resource or activity. Only published items are shown to families.
 */
enum ContentStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Published = 'published';
    case Archived = 'archived';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => __('Draft'),
            self::InReview => __('In review'),
            self::Published => __('Published'),
            self::Archived => __('Archived'),
        };
    }

    /**
     * The status dot colour.
     */
    public function tone(): ?string
    {
        return match ($this) {
            self::Published => 'low',
            self::InReview => 'med',
            default => null,
        };
    }
}
