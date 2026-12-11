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
    case CommunityRehabilitation = 'community_rehabilitation';
    case OneStopCentre = 'one_stop_centre';
    case WelfareOffice = 'welfare_office';
    case CommunityOrganisation = 'community_organisation';

    /**
     * Get the human readable label for the type.
     */
    public function label(): string
    {
        return match ($this) {
            self::CommunityRehabilitation => __('Community rehabilitation centre (PDK)'),
            self::OneStopCentre => __('One-stop disability service centre (PKS)'),
            self::WelfareOffice => __('Social welfare office'),
            self::CommunityOrganisation => __('Registered community organisation'),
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

    /**
     * Whether the listing is community or welfare support rather than a healthcare provider.
     * Community listings are never presented as places that assess or diagnose autism.
     */
    public function isCommunity(): bool
    {
        return in_array($this, [self::CommunityRehabilitation, self::OneStopCentre, self::WelfareOffice, self::CommunityOrganisation, self::Ngo], true);
    }
}
