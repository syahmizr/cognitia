<?php

namespace App\Enums;

enum ChildMemberRole: string
{
    case Parent = 'parent';
    case Caregiver = 'caregiver';
    case Educator = 'educator';
    case OtherObserver = 'other_observer';

    /**
     * Get the human readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Parent => __('Parent'),
            self::Caregiver => __('Caregiver'),
            self::Educator => __('Educator'),
            self::OtherObserver => __('Other observer'),
        };
    }

    /**
     * Get the roles that may be assigned through an invitation.
     *
     * @return array<int, self>
     */
    public static function invitable(): array
    {
        return [self::Caregiver, self::Educator, self::OtherObserver];
    }
}
