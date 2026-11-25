<?php

namespace App\Enums;

/**
 * What kind of place or person a listing is.
 */
enum ProviderType: string
{
    case GovernmentFacility = 'government_facility';
    case Hospital = 'hospital';
    case PrivateClinic = 'private_clinic';
    case Practitioner = 'practitioner';
    case InterventionCentre = 'intervention_centre';
    case Ngo = 'ngo';

    /**
     * Get the human readable label for the type.
     */
    public function label(): string
    {
        return match ($this) {
            self::GovernmentFacility => __('Government health clinic'),
            self::Hospital => __('Government hospital'),
            self::PrivateClinic => __('Private clinic'),
            self::Practitioner => __('Practitioner'),
            self::InterventionCentre => __('Intervention centre'),
            self::Ngo => __('Non-profit organisation'),
        };
    }

    /**
     * Whether the listing is a government facility.
     */
    public function isGovernment(): bool
    {
        return in_array($this, [self::GovernmentFacility, self::Hospital], true);
    }
}
