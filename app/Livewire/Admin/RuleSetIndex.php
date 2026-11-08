<?php

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\CreateRuleSetDraft;
use App\Models\RuleSet;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Rule sets')]
class RuleSetIndex extends Component
{
    public ?int $sourceId = null;

    public string $versionLabel = '';

    /**
     * Prepare the "new draft" modal for the given source rule set.
     */
    public function prepareDraft(int $sourceId): void
    {
        $this->sourceId = RuleSet::findOrFail($sourceId)->id;
        $this->versionLabel = '';

        Flux::modal('create-draft')->show();
    }

    /**
     * Create an editable draft by copying the chosen rule set.
     */
    public function createDraft(CreateRuleSetDraft $createRuleSetDraft): void
    {
        $this->authorize('manage-knowledge-base');

        $source = RuleSet::findOrFail($this->sourceId);

        $this->validate([
            'versionLabel' => [
                'required', 'string', 'max:100',
                Rule::unique('rule_sets', 'version_label')->where('instrument_code', $source->instrument_code),
            ],
        ]);

        $draft = $createRuleSetDraft->handle($source, $this->versionLabel, auth()->user());

        Flux::toast(variant: 'success', text: __('Draft created.'));

        $this->redirectRoute('admin.rule-sets.show', $draft, navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        return view('livewire.admin.rule-set-index', [
            'ruleSets' => RuleSet::query()->withCount(['rules', 'assessments'])->latest()->get(),
        ]);
    }
}
