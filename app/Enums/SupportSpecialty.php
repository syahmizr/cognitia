<?php

namespace App\Enums;

/**
 * A specific kind of service a listed provider offers. A specialty is only ever attached
 * with evidence; it is never inferred from the kind of facility.
 */
enum SupportSpecialty: string
{
    case GeneralChildHealth = 'general_child_health';
    case HospitalSpecialistServices = 'hospital_specialist_services';
    case Paediatrics = 'paediatrics';
    case DevelopmentalPaediatrics = 'developmental_paediatrics';
    case ChildPsychiatry = 'child_psychiatry';
    case ClinicalPsychology = 'clinical_psychology';
    case SpeechLanguageTherapy = 'speech_language_therapy';
    case OccupationalTherapy = 'occupational_therapy';
    case Audiology = 'audiology';
    case EarlyInterventionCentre = 'early_intervention_centre';
    case OtherDevelopmentalSupport = 'other_developmental_support';

    /**
     * Get the human readable label for the specialty.
     */
    public function label(): string
    {
        return match ($this) {
            self::GeneralChildHealth => __('General child health'),
            self::HospitalSpecialistServices => __('Hospital with specialist services'),
            self::Paediatrics => __('Paediatrician'),
            self::DevelopmentalPaediatrics => __('Developmental paediatrics'),
            self::ChildPsychiatry => __('Child and adolescent psychiatry'),
            self::ClinicalPsychology => __('Clinical psychologist'),
            self::SpeechLanguageTherapy => __('Speech-language therapist'),
            self::OccupationalTherapy => __('Occupational therapist'),
            self::Audiology => __('Audiologist'),
            self::EarlyInterventionCentre => __('Early intervention centre'),
            self::OtherDevelopmentalSupport => __('Other developmental support'),
        };
    }

    /**
     * Whether the service is part of the autism assessment and support pathway. General child
     * health, general paediatrics and "hospital with specialist services" are not: offering
     * them says nothing about autism services.
     */
    public function isAutismRelated(): bool
    {
        return ! in_array($this, [self::GeneralChildHealth, self::HospitalSpecialistServices, self::Paediatrics], true);
    }

    /**
     * The services shown to parents in Find professional support.
     *
     * @return list<self>
     */
    public static function autismRelated(): array
    {
        return array_values(array_filter(self::cases(), fn (self $specialty): bool => $specialty->isAutismRelated()));
    }

    /**
     * In plain words, how this professional usually helps a family with autism-related concerns.
     * General descriptions only: each provider's own services must be confirmed with them.
     */
    public function howTheyHelp(): string
    {
        return match ($this) {
            self::DevelopmentalPaediatrics => __('A children\'s doctor who specialises in development. Can carry out a developmental assessment and diagnose autism.'),
            self::ChildPsychiatry => __('A doctor for children\'s mental health and behaviour. Can assess for autism and related conditions.'),
            self::ClinicalPsychology => __('Assesses thinking, behaviour and emotions, and supports children and parents with strategies.'),
            self::SpeechLanguageTherapy => __('Helps with communication: understanding, talking, gestures and social interaction.'),
            self::OccupationalTherapy => __('Helps with everyday skills, play, movement and how a child responds to sounds, touch and other senses.'),
            self::Audiology => __('Checks hearing, which is usually part of assessing communication or autism concerns.'),
            self::EarlyInterventionCentre => __('Structured programmes for young children with developmental needs, often with family involvement.'),
            self::OtherDevelopmentalSupport => __('Other services that support children\'s development and their families.'),
            default => __('General health care; ask whether developmental services are available.'),
        };
    }

    /**
     * The stage this specialty normally belongs to.
     */
    public function defaultStage(): SupportStage
    {
        return match ($this) {
            self::GeneralChildHealth => SupportStage::InitialScreening,
            self::HospitalSpecialistServices, self::Paediatrics, self::DevelopmentalPaediatrics, self::ChildPsychiatry => SupportStage::SpecialistAssessment,
            self::ClinicalPsychology, self::SpeechLanguageTherapy, self::OccupationalTherapy, self::Audiology => SupportStage::AlliedHealth,
            self::EarlyInterventionCentre, self::OtherDevelopmentalSupport => SupportStage::EarlyIntervention,
        };
    }

    /**
     * Get the icon shown with the specialty.
     */
    public function icon(): string
    {
        return match ($this) {
            self::GeneralChildHealth => 'heart',
            self::HospitalSpecialistServices => 'building-library',
            self::Paediatrics, self::DevelopmentalPaediatrics, self::ChildPsychiatry => 'user',
            self::ClinicalPsychology => 'chat-bubble-left-ellipsis',
            self::SpeechLanguageTherapy => 'chat-bubble-bottom-center-text',
            self::OccupationalTherapy => 'squares-2x2',
            self::Audiology => 'bell',
            self::EarlyInterventionCentre, self::OtherDevelopmentalSupport => 'sparkles',
        };
    }
}
