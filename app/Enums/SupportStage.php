<?php

namespace App\Enums;

/**
 * The step in a family's path to support that a listed service belongs to.
 */
enum SupportStage: string
{
    case InitialScreening = 'initial_screening';
    case SpecialistAssessment = 'specialist_assessment';
    case AlliedHealth = 'allied_health';
    case EarlyIntervention = 'early_intervention';
    case CommunitySupport = 'community_support';

    /**
     * Get the human readable label for the stage.
     */
    public function label(): string
    {
        return match ($this) {
            self::CommunitySupport => __('Community and family support'),
            self::InitialScreening => __('Initial developmental screening'),
            self::SpecialistAssessment => __('Specialist assessment'),
            self::AlliedHealth => __('Allied health support'),
            self::EarlyIntervention => __('Early intervention'),
        };
    }

    /**
     * One sentence explaining what this stage is for.
     */
    public function description(): string
    {
        return match ($this) {
            self::InitialScreening => __('A usual first stop for developmental concerns, such as your child\'s health clinic.'),
            self::SpecialistAssessment => __('Assessment by a specialist. This usually needs a referral from a doctor.'),
            self::AlliedHealth => __('Therapy and support such as speech, occupational therapy, psychology and hearing.'),
            self::EarlyIntervention => __('Programmes that support young children\'s development and their families.'),
            self::CommunitySupport => __('Welfare, community rehabilitation and family support. These are not healthcare or diagnostic services.'),
        };
    }

    /**
     * Get the illustration shown with the stage.
     */
    public function illustration(): string
    {
        return match ($this) {
            self::InitialScreening => 'heart',
            self::SpecialistAssessment => 'clipboard-check',
            self::AlliedHealth => 'message-circle-more',
            self::EarlyIntervention => 'sprout',
            self::CommunitySupport => 'users',
        };
    }
}
