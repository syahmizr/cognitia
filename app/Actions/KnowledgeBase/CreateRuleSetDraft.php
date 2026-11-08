<?php

namespace App\Actions\KnowledgeBase;

use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\Recommendation;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateRuleSetDraft
{
    /**
     * Copy an existing rule set (rules, conditions and recommendations) into a new editable draft.
     */
    public function handle(RuleSet $source, string $versionLabel, User $admin): RuleSet
    {
        $source->load('rules.conditions', 'recommendations');

        return DB::transaction(function () use ($source, $versionLabel, $admin): RuleSet {
            $draft = $source->replicate(['status', 'activated_at', 'approved_by_user_id', 'active_instrument_code']);
            $draft->fill(['version_label' => $versionLabel, 'status' => VersionStatus::Draft]);
            $draft->save();

            $recommendationIds = $source->recommendations->mapWithKeys(fn (Recommendation $recommendation) => [
                $recommendation->id => $draft->recommendations()->create(
                    $recommendation->only(['code', 'title', 'explanation', 'recommendation_text']),
                )->id,
            ]);

            $source->rules->each(function (Rule $rule) use ($draft, $recommendationIds): void {
                $copy = $draft->rules()->create([
                    ...$rule->only(['code', 'name', 'stage', 'priority', 'concludes_risk_level', 'concludes_outcome', 'explanation', 'source_reference']),
                    'recommendation_id' => $recommendationIds[$rule->recommendation_id],
                ]);

                $rule->conditions->each(fn (RuleCondition $condition) => $copy->conditions()->create(
                    $condition->only(['fact_key', 'operator', 'value_min', 'value_max']),
                ));
            });

            AuditLog::record('rule_set.draft_created', $draft, metadata: ['source' => $source->version_label], actor: $admin);

            return $draft;
        });
    }
}
