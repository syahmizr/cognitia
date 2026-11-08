<?php

namespace Database\Seeders;

use App\Enums\RuleStage;
use App\Enums\VersionStatus;
use App\Models\InstrumentVersion;
use App\Models\ObservationPrompt;
use App\Models\RuleSet;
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
            $this->seedRuleSet();
            $this->seedObservationPrompts();
        });
    }

    /**
     * Create the M-CHAT-R instrument with placeholder wording.
     *
     * The official wording is copyrighted; the administrator enters the verbatim text in a
     * new draft version once the rights holder has granted permission.
     */
    private function seedInstrument(): void
    {
        if (InstrumentVersion::query()->where('code', InstrumentVersion::MCHAT_R)->exists()) {
            return;
        }

        $instrument = InstrumentVersion::create([
            'code' => InstrumentVersion::MCHAT_R,
            'name' => 'Modified Checklist for Autism in Toddlers, Revised (M-CHAT-R)',
            'language' => 'ms',
            'version_label' => 'Malay v2 (placeholder wording)',
            'copyright_notice' => Mchat::COPYRIGHT_NOTICE,
            'instructions' => '[Enter the official M-CHAT-R respondent instructions (Bahasa Melayu) here once permission is confirmed.]',
            'min_age_months' => 16,
            'max_age_months' => 30,
            'status' => VersionStatus::Active,
            'activated_at' => now(),
        ]);

        Mchat::seedPlaceholderItems($instrument);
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
