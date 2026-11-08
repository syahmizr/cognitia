<?php

namespace App\Actions\Screening;

use App\Enums\AssessmentStatus;
use App\Enums\FactKey;
use App\Enums\RuleStage;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\AuditLog;
use App\Models\ChecklistItem;
use App\Models\Rule;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleEngine;
use App\Services\Screening\MchatScorer;
use App\Support\Mchat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompleteScreening
{
    public function __construct(
        private MchatScorer $scorer,
        private RuleEngine $engine,
    ) {}

    /**
     * Submit a draft screening: score the answers, run the inference engine and store the result.
     *
     * The assessment row is locked and its status re-checked inside the transaction, so a
     * double submission cannot produce two results.
     *
     * @throws ValidationException
     */
    public function handle(User $parent, Assessment $assessment): Assessment
    {
        return DB::transaction(function () use ($parent, $assessment): Assessment {
            /** @var Assessment $assessment */
            $assessment = Assessment::query()->lockForUpdate()->findOrFail($assessment->id);

            if ($assessment->isCompleted()) {
                throw ValidationException::withMessages(['answers' => __('This screening has already been submitted.')]);
            }

            $child = $assessment->child;
            $instrument = $assessment->instrumentVersion;
            $ageInMonths = $child->ageInMonths();

            if (! $instrument->acceptsAge($ageInMonths)) {
                throw ValidationException::withMessages(['answers' => StartScreening::ineligibleMessage($instrument, $child, $ageInMonths)]);
            }

            $ruleSet = RuleSet::active();

            if ($ruleSet === null) {
                throw ValidationException::withMessages(['answers' => __('Screening is not available at the moment because no rule set has been published.')]);
            }

            $items = $instrument->items()->get();
            $responses = $assessment->responses()->get()->keyBy('checklist_item_id');

            $unanswered = $items->reject(fn (ChecklistItem $item): bool => $responses->has($item->id));

            if ($unanswered->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'answers' => __('Please answer every question before submitting. Unanswered: :items.', ['items' => $unanswered->pluck('item_number')->implode(', ')]),
                ]);
            }

            $score = $this->scorer->score($items, $responses->map(fn (AssessmentResponse $response) => $response->answer)->all());

            $inference = $this->engine->infer($ruleSet, [
                FactKey::TotalScore->value => $score->totalScore,
                FactKey::ChildAgeMonths->value => $ageInMonths,
            ], RuleStage::Screening);

            $conclusion = $inference->conclusion;
            $recommendation = $conclusion->recommendation;

            foreach ($responses as $itemId => $response) {
                $response->update(['is_risk' => $score->riskByItemId[$itemId]]);
            }

            foreach ($inference->firedRules->values() as $index => $rule) {
                $assessment->ruleMatches()->create([
                    'rule_id' => $rule->id,
                    'fired_order' => $index + 1,
                    'facts_snapshot' => $inference->facts,
                ]);
            }

            $assessment->update([
                'status' => AssessmentStatus::Completed,
                'completed_by_user_id' => $parent->id,
                'rule_set_id' => $ruleSet->id,
                'scoring_algorithm_version' => Mchat::SCORING_ALGORITHM_VERSION,
                'child_age_months' => $ageInMonths,
                'total_score' => $score->totalScore,
                'risk_level' => $conclusion->concludes_risk_level,
                'outcome' => $conclusion->concludes_outcome,
                'recommendation_id' => $recommendation->id,
                'completed_at' => now(),
                'result_snapshot' => [
                    'recommendation' => [
                        'title' => $recommendation->title,
                        'explanation' => $recommendation->explanation,
                        'recommendation_text' => $recommendation->recommendation_text,
                    ],
                    'fired_rules' => $inference->firedRules->map(fn (Rule $rule): array => [
                        'code' => $rule->code,
                        'name' => $rule->name,
                        'statement' => $rule->describe(),
                        'explanation' => $rule->explanation,
                        'source_reference' => $rule->source_reference,
                    ])->values()->all(),
                    'failed_items' => $score->failedItemNumbers,
                    'instrument' => [
                        'name' => $instrument->name,
                        'version_label' => $instrument->version_label,
                        'copyright_notice' => $instrument->copyright_notice,
                    ],
                    'rule_set' => [
                        'name' => $ruleSet->name,
                        'version_label' => $ruleSet->version_label,
                    ],
                ],
            ]);

            AuditLog::record('assessment.completed', $assessment, $child->id, ['risk_level' => $conclusion->concludes_risk_level->value], $parent);

            return $assessment;
        });
    }
}
