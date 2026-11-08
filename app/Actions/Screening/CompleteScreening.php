<?php

namespace App\Actions\Screening;

use App\Enums\AnswerValue;
use App\Enums\FactKey;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\ChecklistItem;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\Rule;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleEngine;
use App\Services\Screening\MchatScorer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompleteScreening
{
    public function __construct(
        private MchatScorer $scorer,
        private RuleEngine $engine,
    ) {}

    /**
     * Score the parent's M-CHAT-R answers, run the inference engine and store the result.
     *
     * @param  array<int, string>  $answersByItemId
     *
     * @throws ValidationException
     */
    public function handle(User $parent, ChildProfile $child, InstrumentVersion $instrument, RuleSet $ruleSet, array $answersByItemId): Assessment
    {
        $ageInMonths = $child->ageInMonths();

        if (! $instrument->acceptsAge($ageInMonths)) {
            throw ValidationException::withMessages([
                'answers' => __('The M-CHAT-R is valid only for children aged :min to :max months. :name is :age months old.', [
                    'min' => $instrument->min_age_months,
                    'max' => $instrument->max_age_months,
                    'name' => $child->display_name,
                    'age' => $ageInMonths,
                ]),
            ]);
        }

        $items = $instrument->items()->get();

        $answers = collect($answersByItemId)
            ->map(fn (string $answer): ?AnswerValue => AnswerValue::tryFrom($answer))
            ->filter()
            ->all();

        if ($items->contains(fn (ChecklistItem $item): bool => ! isset($answers[$item->id]))) {
            throw ValidationException::withMessages(['answers' => __('Please answer every question before submitting.')]);
        }

        $score = $this->scorer->score($items, $answers);

        $inference = $this->engine->infer($ruleSet, [
            FactKey::TotalScore->value => $score->totalScore,
            FactKey::ChildAgeMonths->value => $ageInMonths,
        ]);

        $conclusion = $inference->conclusion;
        $recommendation = $conclusion->recommendation;

        return DB::transaction(function () use ($parent, $child, $instrument, $ruleSet, $items, $answers, $score, $inference, $conclusion, $recommendation, $ageInMonths): Assessment {
            $assessment = Assessment::create([
                'child_profile_id' => $child->id,
                'completed_by_user_id' => $parent->id,
                'instrument_version_id' => $instrument->id,
                'rule_set_id' => $ruleSet->id,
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
                    ])->all(),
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

            foreach ($items as $item) {
                $assessment->responses()->create([
                    'checklist_item_id' => $item->id,
                    'answer' => $answers[$item->id],
                    'is_risk' => $score->riskByItemId[$item->id],
                ]);
            }

            foreach ($inference->firedRules->values() as $index => $rule) {
                $assessment->ruleMatches()->create([
                    'rule_id' => $rule->id,
                    'fired_order' => $index + 1,
                    'facts_snapshot' => $inference->facts,
                ]);
            }

            AuditLog::record('assessment.completed', $assessment, $child->id, ['risk_level' => $conclusion->concludes_risk_level->value], $parent);

            return $assessment;
        });
    }
}
