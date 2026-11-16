<?php

namespace App\Enums;

enum AppointmentType: string
{
    case FollowupInterview = 'followup_interview';
    case DiagnosticEvaluation = 'diagnostic_evaluation';
    case EarlyIntervention = 'early_intervention';
    case DevelopmentalCheck = 'developmental_check';
    case Other = 'other';

    /**
     * Get the human readable label for the appointment type.
     */
    public function label(): string
    {
        return match ($this) {
            self::FollowupInterview => __('M-CHAT-R/F Follow-Up interview'),
            self::DiagnosticEvaluation => __('Diagnostic evaluation'),
            self::EarlyIntervention => __('Early intervention assessment'),
            self::DevelopmentalCheck => __('Developmental check / child health visit'),
            self::Other => __('Other appointment'),
        };
    }

    /**
     * Get the icon used for the appointment type.
     */
    public function icon(): string
    {
        return match ($this) {
            self::FollowupInterview => 'clipboard-document-list',
            self::DiagnosticEvaluation => 'user-circle',
            self::EarlyIntervention => 'hand-raised',
            self::DevelopmentalCheck => 'heart',
            self::Other => 'calendar',
        };
    }

    /**
     * Practical, non-clinical preparation guidance for the appointment.
     *
     * @return array<int, string>
     */
    public function preparation(): array
    {
        $common = [
            __('Bring the Cognitia report (Report → Download PDF) so the professional can see the screening results and observations.'),
            __('Bring your child\'s health record book (Buku Rekod Kesihatan Kanak-Kanak) and any previous medical or hearing reports.'),
            __('Write down your main concerns and examples of what you have noticed, and any questions you want to ask.'),
        ];

        $specific = match ($this) {
            self::FollowupInterview => [
                __('The professional will ask about the items your child did not pass in the M-CHAT-R. Think of recent, everyday examples for each.'),
                __('Afterwards, record the PASS/FAIL results in Cognitia to complete the screening.'),
            ],
            self::DiagnosticEvaluation => [
                __('Ask the caregivers and educators who know your child to add recent observations in Cognitia beforehand.'),
                __('Allow enough time; a full evaluation can take longer than a routine visit.'),
            ],
            self::EarlyIntervention => [
                __('Bring the referral letter or result from the diagnostic evaluation, if you have one.'),
                __('Ask what support is available near your home or childcare centre.'),
            ],
            self::DevelopmentalCheck => [
                __('Mention any change you have noticed since the last visit, including in communication, play and social interaction.'),
            ],
            self::Other => [],
        };

        return [...$specific, ...$common];
    }
}
