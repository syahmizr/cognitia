<?php

namespace App\Enums;

/**
 * The topics of the parent resource library.
 */
enum ResourceCategory: string
{
    case AutismAwareness = 'autism_awareness';
    case ChildDevelopment = 'child_development';
    case Communication = 'communication';
    case SocialInteraction = 'social_interaction';
    case Sensory = 'sensory';
    case FamilySupport = 'family_support';
    case EarlyIntervention = 'early_intervention';
    case ProfessionalServices = 'professional_services';
    case CaregiverEducation = 'caregiver_education';

    /**
     * Get the human readable label for the category.
     */
    public function label(): string
    {
        return match ($this) {
            self::AutismAwareness => __('Autism awareness'),
            self::ChildDevelopment => __('Child development'),
            self::Communication => __('Communication'),
            self::SocialInteraction => __('Social interaction'),
            self::Sensory => __('Sensory experiences'),
            self::FamilySupport => __('Family support'),
            self::EarlyIntervention => __('Early intervention'),
            self::ProfessionalServices => __('Professional services'),
            self::CaregiverEducation => __('Caregiver education'),
        };
    }
}
