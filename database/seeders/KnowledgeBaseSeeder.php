<?php

namespace Database\Seeders;

use App\Enums\VersionStatus;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Support\Mchat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeBaseSeeder extends Seeder
{
    /**
     * Seed the M-CHAT-R instrument and the official interpretation rule set.
     *
     * Item wording is a placeholder: the administrator enters the verbatim official
     * text in a new draft once the rights holder has granted permission.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            if (! InstrumentVersion::query()->where('code', InstrumentVersion::MCHAT_R)->exists()) {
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

            if (! RuleSet::query()->where('instrument_code', InstrumentVersion::MCHAT_R)->exists()) {
                $ruleSet = RuleSet::create([
                    'instrument_code' => InstrumentVersion::MCHAT_R,
                    'name' => 'M-CHAT-R/F scoring algorithm',
                    'version_label' => 'v1.0',
                    'source_reference' => 'Robins, D. L., Fein, D., & Barton, M. (2009). M-CHAT-R/F, Malay version (rev. 10 Aug 2018), page 3: Algoritma Pemarkahan.',
                    'status' => VersionStatus::Active,
                    'activated_at' => now(),
                ]);

                Mchat::seedOfficialRules($ruleSet);
            }
        });
    }
}
