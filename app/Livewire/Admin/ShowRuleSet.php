<?php

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\ActivateRuleSet;
use App\Models\AuditLog;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use App\Services\Inference\RuleSetValidator;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Rule set')]
class ShowRuleSet extends Component
{
    public RuleSet $ruleSet;

    public ?int $editingConditionId = null;

    public ?int $valueMin = null;

    public ?int $valueMax = null;

    public ?int $editingRecommendationId = null;

    public string $recommendationTitle = '';

    public string $recommendationExplanation = '';

    public string $recommendationText = '';

    /**
     * Load the rule set.
     */
    public function mount(RuleSet $ruleSet): void
    {
        $this->authorize('manage-knowledge-base');

        $this->ruleSet = $ruleSet;
    }

    /**
     * Open the condition editor.
     */
    public function editCondition(int $conditionId): void
    {
        $condition = $this->findCondition($conditionId);

        $this->editingConditionId = $condition->id;
        $this->valueMin = $condition->value_min;
        $this->valueMax = $condition->value_max;

        Flux::modal('edit-condition')->show();
    }

    /**
     * Save the threshold values of a draft condition.
     */
    public function saveCondition(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->ruleSet->isEditable(), 403, __('Published rule sets cannot be edited.'));

        $this->validate([
            'valueMin' => ['nullable', 'integer', 'min:0', 'max:100'],
            'valueMax' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $condition = $this->findCondition($this->editingConditionId);

        $condition->update(['value_min' => $this->valueMin, 'value_max' => $this->valueMax]);

        AuditLog::record('rule_set.condition_updated', $condition, metadata: ['rule' => $condition->rule->code]);

        Flux::modal('edit-condition')->close();
        Flux::toast(variant: 'success', text: __('Condition saved.'));
    }

    /**
     * Open the recommendation editor.
     */
    public function editRecommendation(int $recommendationId): void
    {
        $recommendation = $this->ruleSet->recommendations()->findOrFail($recommendationId);

        $this->editingRecommendationId = $recommendation->id;
        $this->recommendationTitle = $recommendation->title;
        $this->recommendationExplanation = $recommendation->explanation;
        $this->recommendationText = $recommendation->recommendation_text;

        Flux::modal('edit-recommendation')->show();
    }

    /**
     * Save the wording of a draft recommendation.
     */
    public function saveRecommendation(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->ruleSet->isEditable(), 403, __('Published rule sets cannot be edited.'));

        $this->validate([
            'recommendationTitle' => ['required', 'string', 'max:255'],
            'recommendationExplanation' => ['required', 'string', 'max:2000'],
            'recommendationText' => ['required', 'string', 'max:4000'],
        ]);

        $recommendation = $this->ruleSet->recommendations()->findOrFail($this->editingRecommendationId);

        $recommendation->update([
            'title' => $this->recommendationTitle,
            'explanation' => $this->recommendationExplanation,
            'recommendation_text' => $this->recommendationText,
        ]);

        AuditLog::record('rule_set.recommendation_updated', $recommendation, metadata: ['code' => $recommendation->code]);

        Flux::modal('edit-recommendation')->close();
        Flux::toast(variant: 'success', text: __('Recommendation saved.'));
    }

    /**
     * Validate and publish the draft rule set.
     */
    public function activate(ActivateRuleSet $activateRuleSet): void
    {
        $this->authorize('manage-knowledge-base');

        $activateRuleSet->handle($this->ruleSet, auth()->user());

        $this->ruleSet->refresh();

        Flux::modal('activate-rule-set')->close();
        Flux::toast(variant: 'success', text: __('Rule set activated.'));
    }

    /**
     * Delete an unused draft rule set.
     */
    public function deleteDraft(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->ruleSet->isEditable(), 403);

        AuditLog::record('rule_set.draft_deleted', $this->ruleSet);

        $this->ruleSet->delete();

        $this->redirectRoute('admin.rule-sets.index', navigate: true);
    }

    /**
     * Find a condition belonging to this rule set.
     */
    private function findCondition(?int $conditionId): RuleCondition
    {
        return RuleCondition::query()
            ->whereHas('rule', fn ($query) => $query->where('rule_set_id', $this->ruleSet->id))
            ->findOrFail($conditionId);
    }

    /**
     * Render the component.
     */
    public function render(RuleSetValidator $validator): View
    {
        $this->authorize('manage-knowledge-base');

        $this->ruleSet->load(['rules.conditions', 'rules.recommendation', 'recommendations', 'approvedBy']);

        return view('livewire.admin.show-rule-set', [
            'ruleSet' => $this->ruleSet,
            'validationErrors' => $this->ruleSet->isEditable() ? $validator->validate($this->ruleSet) : [],
        ]);
    }
}
