<?php

namespace App\Actions\Screening;

use App\Enums\FactKey;
use App\Enums\FollowupItemResult;
use App\Enums\RuleStage;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\FollowupResult;
use App\Models\Rule;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleEngine;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Records the outcome of the M-CHAT-R/F Follow-Up interview.
 *
 * The interview itself is conducted by a trained professional using the official
 * Follow-Up flowcharts; Cognitia does not reproduce or administer it. The parent
 * enters the PASS/FAIL result for each initially failed item, and the follow-up
 * rules of the knowledge base determine whether the child screens positive.
 */
class RecordFollowupResults
{
    public function __construct(private RuleEngine $engine) {}

    /**
     * Store the Follow-Up results and the inferred outcome.
     *
     * @param  array<int, FollowupItemResult>  $resultsByItemId
     *
     * @throws ValidationException
     */
    public function handle(User $parent, Assessment $assessment, array $resultsByItemId, string $interviewedOn, ?string $interviewerName): FollowupResult
    {
        return DB::transaction(function () use ($parent, $assessment, $resultsByItemId, $interviewedOn, $interviewerName): FollowupResult {
            /** @var Assessment $assessment */
            $assessment = Assessment::query()->lockForUpdate()->findOrFail($assessment->id);

            if (! $assessment->awaitsFollowup()) {
                throw ValidationException::withMessages(['results' => __('Follow-Up results can only be recorded once, for a medium-risk screening.')]);
            }

            $followedUpItemIds = $assessment->responses()->where('is_risk', true)->pluck('checklist_item_id')->sort()->values()->all();
            $submittedItemIds = collect(array_keys($resultsByItemId))->sort()->values()->all();

            if ($followedUpItemIds !== $submittedItemIds) {
                throw ValidationException::withMessages(['results' => __('Enter a PASS or FAIL result for every item that was followed up.')]);
            }

            $ruleSet = $this->ruleSetFor($assessment);
            $failCount = collect($resultsByItemId)->filter(fn (FollowupItemResult $result): bool => $result === FollowupItemResult::Fail)->count();

            $inference = $this->engine->infer($ruleSet, [FactKey::FollowupFailCount->value => $failCount], RuleStage::Followup);
            $conclusion = $inference->conclusion;
            $recommendation = $conclusion->recommendation;

            $followup = $assessment->followupResult()->create([
                'recorded_by_user_id' => $parent->id,
                'interviewer_name' => $interviewerName,
                'interviewed_on' => $interviewedOn,
                'fail_count' => $failCount,
                'outcome' => $conclusion->concludes_outcome,
                'rule_id' => $conclusion->id,
                'recommendation_id' => $recommendation->id,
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
                    'failed_items' => $assessment->responses()
                        ->whereIn('checklist_item_id', collect($resultsByItemId)->filter(fn (FollowupItemResult $result) => $result === FollowupItemResult::Fail)->keys())
                        ->with('checklistItem')
                        ->get()
                        ->map(fn ($response): int => $response->checklistItem->item_number)
                        ->sort()
                        ->values()
                        ->all(),
                ],
            ]);

            foreach ($resultsByItemId as $itemId => $result) {
                $followup->itemResults()->create(['checklist_item_id' => $itemId, 'result' => $result]);
            }

            AuditLog::record('followup.recorded', $followup, $assessment->child_profile_id, ['outcome' => $conclusion->concludes_outcome->value], $parent);

            return $followup;
        });
    }

    /**
     * Use the assessment's own rule set when it contains follow-up rules; otherwise the active one.
     *
     * @throws ValidationException
     */
    private function ruleSetFor(Assessment $assessment): RuleSet
    {
        $original = $assessment->ruleSet;

        if ($original !== null && $original->rules()->where('stage', RuleStage::Followup)->exists()) {
            return $original;
        }

        return RuleSet::active() ?? throw ValidationException::withMessages(['results' => __('No rule set has been published.')]);
    }
}
