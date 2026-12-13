<?php

namespace Database\Seeders;

use App\Enums\RuleStage;
use App\Enums\VersionStatus;
use App\Models\InstrumentVersion;
use App\Models\ObservationPrompt;
use App\Models\RuleSet;
use App\Support\AqChild;
use App\Support\Mchat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the knowledge base. Safe to run repeatedly: it only adds what is missing and
 * never edits a published version (a newer version is added and activated instead).
 */
class KnowledgeBaseSeeder extends Seeder
{
    /**
     * The version label of the current official rule set (both M-CHAT-R/F stages).
     */
    public const RULE_SET_VERSION = 'v1.1';

    /**
     * Seed the instrument, the official rule set and the observation prompts.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedInstrument();
            $this->seedEnglishInstrument();
            AqChild::seedDraft();
            AqChild::seedEnglishDraft();
            $this->seedRuleSet();
            $this->seedObservationPrompts();
        });
    }

    /**
     * Create the official M-CHAT-R (Bahasa Melayu) version and make it the active one.
     *
     * Any earlier version (such as the placeholder draft) is retired, not edited, so past
     * assessments keep pointing at the exact version they used.
     */
    private function seedInstrument(): void
    {
        $existing = InstrumentVersion::query()
            ->where('code', InstrumentVersion::MCHAT_R)
            ->where('language', 'ms')
            ->where('version_label', Mchat::OFFICIAL_VERSION_LABEL)
            ->first();

        if ($existing !== null) {
            if ($existing->permission_reference === null) {
                $existing->update(['permission_reference' => Mchat::PERMISSION_REFERENCE]);
            }

            return;
        }

        InstrumentVersion::query()
            ->where('code', InstrumentVersion::MCHAT_R)
            ->where('language', 'ms')
            ->where('status', VersionStatus::Active)
            ->update(['status' => VersionStatus::Retired]);

        $instrument = InstrumentVersion::create([
            'code' => InstrumentVersion::MCHAT_R,
            'name' => 'Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R)',
            'language' => 'ms',
            'version_label' => Mchat::OFFICIAL_VERSION_LABEL,
            'copyright_notice' => Mchat::COPYRIGHT_NOTICE,
            'instructions' => Mchat::INSTRUCTIONS,
            'permission_reference' => Mchat::PERMISSION_REFERENCE,
            'min_age_months' => 16,
            'max_age_months' => 30,
            'status' => VersionStatus::Active,
            'activated_at' => now(),
        ]);

        Mchat::seedOfficialItems($instrument);
    }

    /**
     * Create the official English M-CHAT-R version and make it active alongside the Malay
     * one. Both use the same rule set: the items, their order and the scoring are identical.
     */
    private function seedEnglishInstrument(): void
    {
        $exists = InstrumentVersion::query()
            ->where('code', InstrumentVersion::MCHAT_R)
            ->where('language', 'en')
            ->where('version_label', Mchat::ENGLISH_VERSION_LABEL)
            ->exists();

        if ($exists) {
            return;
        }

        $hasActiveEnglish = InstrumentVersion::query()
            ->where('code', InstrumentVersion::MCHAT_R)
            ->where('language', 'en')
            ->where('status', VersionStatus::Active)
            ->exists();

        $instrument = InstrumentVersion::create([
            'code' => InstrumentVersion::MCHAT_R,
            'name' => 'Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R)',
            'language' => 'en',
            'version_label' => Mchat::ENGLISH_VERSION_LABEL,
            'copyright_notice' => Mchat::COPYRIGHT_NOTICE,
            'instructions' => Mchat::ENGLISH_INSTRUCTIONS,
            'permission_reference' => Mchat::PERMISSION_REFERENCE,
            'source_reference' => 'Robins, D. L., Fein, D., & Barton, M. (2009). M-CHAT-R/F, English version, terminology update 4 March 2025, page 3.',
            'min_age_months' => 16,
            'max_age_months' => 30,
            'status' => $hasActiveEnglish ? VersionStatus::Draft : VersionStatus::Active,
            'activated_at' => $hasActiveEnglish ? null : now(),
        ]);

        Mchat::seedOfficialEnglishItems($instrument);
    }

    /**
     * Ensure the active rule set contains the official rules for both stages.
     */
    private function seedRuleSet(): void
    {
        $active = RuleSet::active();

        if ($active !== null && $active->rules()->where('stage', RuleStage::Followup)->exists()) {
            return;
        }

        if (RuleSet::query()->where('instrument_code', InstrumentVersion::MCHAT_R)->where('version_label', self::RULE_SET_VERSION)->exists()) {
            return;
        }

        $active?->update(['status' => VersionStatus::Retired]);

        $ruleSet = RuleSet::create([
            'instrument_code' => InstrumentVersion::MCHAT_R,
            'name' => 'M-CHAT-R/F scoring algorithm',
            'version_label' => self::RULE_SET_VERSION,
            'source_reference' => 'Robins, D. L., Fein, D., & Barton, M. (2009). M-CHAT-R/F, Malay version (rev. 10 Aug 2018): page 3 (Algoritma Pemarkahan) and page 6 (Follow-Up instructions).',
            'status' => VersionStatus::Active,
            'activated_at' => now(),
        ]);

        Mchat::seedOfficialRules($ruleSet);
    }

    /**
     * Create the default structured observation prompts (Cognitia's own, non-scored).
     *
     * The areas follow the two ASD symptom domains described in DSM-5-TR (APA, 2022),
     * as cited in the project report, with sensory responses listed separately because
     * DSM-5-TR includes them under restricted and repetitive behaviours. They require
     * review by a domain expert.
     */
    private function seedObservationPrompts(): void
    {
        if (ObservationPrompt::query()->exists()) {
            return;
        }

        $prompts = [
            ['Social interaction', 'How did the child interact with adults or other children during this observation?', 'For example joining in, taking turns, showing interest in others, or preferring to be alone.'],
            ['Communication', 'How did the child communicate what they wanted or felt?', 'For example words, sounds, gestures, facial expressions or eye contact.'],
            ['Play', 'How did the child play with toys or join in activities?', 'Describe what the child did with the toys or activity.'],
            ['Routines and repeated behaviour', 'Did you notice repeated movements, very strong interests, or difficulty with changes to routine?', 'Describe what happened and how often.'],
            ['Sensory responses', 'How did the child respond to sounds, textures, lights or other sensations?', 'For example strong reactions, or unusual interest in how things look, feel or sound.'],
        ];

        foreach ($prompts as $index => [$area, $prompt, $helpText]) {
            ObservationPrompt::create([
                'area' => $area,
                'prompt' => $prompt,
                'help_text' => $helpText,
                'sort_order' => ($index + 1) * 10,
                'is_active' => true,
            ]);
        }
    }
}
