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
            self::Home => __('Home'),
            self::ChildcareSchool => __('Childcare centre / school'),
            self::Community => __('Community (e.g. playground, shop)'),
            self::Other => __('Other'),
        };
    }
}
