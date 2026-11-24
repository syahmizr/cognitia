<?php

namespace App\Enums;

enum ObservationEnvironment: string
{
    case Home = 'home';
    case ChildcareSchool = 'childcare_school';
    case Community = 'community';
    case Other = 'other';

    /**
     * Get the human readable label for the environment.
     */
    public function label(): string
    {
        return match ($this) {
            self::Home => __('At home'),
            self::ChildcareSchool => __('Childcare centre / school'),
            self::Community => __('Community (e.g. playground, shop)'),
            self::Other => __('Other'),
        };
    }

    /**
     * Get the Heroicon that represents the environment.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Home => 'home-modern',
            self::ChildcareSchool => 'building-library',
            self::Community => 'map-pin',
            self::Other => 'squares-2x2',
        };
    }
}
