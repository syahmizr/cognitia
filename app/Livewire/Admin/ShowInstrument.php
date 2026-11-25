<?php

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\ActivateInstrumentVersion;
use App\Enums\AnswerValue;
use App\Enums\ScoringDirection;
use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\InstrumentVersion;
use App\Services\Screening\InstrumentVersionValidator;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Instrument version')]
class ShowInstrument extends Component
{
    public InstrumentVersion $instrumentVersion;

    public ?int $editingItemId = null;

    public string $questionText = '';

    public string $exampleText = '';

    public string $riskAnswer = '';

    public string $scoringDirection = '';

    public string $instructions = '';

    public string $permissionReference = '';

    /**
     * Load the instrument version.
     */
    public function mount(InstrumentVersion $instrumentVersion): void
    {
        $this->authorize('manage-knowledge-base');

        $this->instrumentVersion = $instrumentVersion;
        $this->instructions = $instrumentVersion->instructions ?? '';
        $this->permissionReference = $instrumentVersion->permission_reference ?? '';
    }

    /**
     * Open the item editor for a draft item.
     */
    public function editItem(int $itemId): void
    {
        $item = $this->instrumentVersion->items()->findOrFail($itemId);

        $this->editingItemId = $item->id;
        $this->questionText = $item->question_text;
        $this->exampleText = $item->example_text ?? '';
        $this->riskAnswer = $item->risk_answer->value ?? '';
        $this->scoringDirection = $item->scoring_direction->value ?? '';

        Flux::modal('edit-item')->show();
    }

    /**
     * Save the verbatim wording of a draft item.
     */
    public function saveItem(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->instrumentVersion->isEditable(), 403, __('Published versions cannot be edited.'));

        $isLikert = $this->instrumentVersion->usesLikert();

        $this->validate([
            'questionText' => ['required', 'string', 'max:1000'],
            'exampleText' => ['nullable', 'string', 'max:1000'],
            'riskAnswer' => $isLikert ? ['nullable'] : ['required', Rule::enum(AnswerValue::class)],
            'scoringDirection' => $isLikert ? ['nullable', Rule::enum(ScoringDirection::class)] : ['nullable'],
        ]);

        $item = $this->instrumentVersion->items()->findOrFail($this->editingItemId);

        $item->update([
            'question_text' => $this->questionText,
            'example_text' => $this->exampleText ?: null,
            'risk_answer' => $isLikert ? null : $this->riskAnswer,
            'scoring_direction' => $isLikert ? ($this->scoringDirection ?: null) : null,
        ]);

        AuditLog::record('instrument.item_updated', $item, metadata: ['item_number' => $item->item_number]);

        Flux::modal('edit-item')->close();
        Flux::toast(variant: 'success', text: __('Item :number saved.', ['number' => $item->item_number]));
    }

    /**
     * Save the verbatim respondent instructions of a draft version.
     */
    public function saveInstructions(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->instrumentVersion->isEditable(), 403);

        $this->validate(['instructions' => ['nullable', 'string', 'max:3000']]);

        $this->instrumentVersion->update(['instructions' => $this->instructions ?: null]);

        AuditLog::record('instrument.instructions_updated', $this->instrumentVersion);

        Flux::toast(variant: 'success', text: __('Instructions saved.'));
    }

    /**
     * Record the rights holder's permission for electronic use.
     *
     * Permission is a record about the version, not part of its content, so it can be
     * recorded on a published version too. Items and instructions stay frozen.
     */
    public function savePermission(): void
    {
        $this->authorize('manage-knowledge-base');

        $this->validate(['permissionReference' => ['nullable', 'string', 'max:2000']]);

        $this->instrumentVersion->update(['permission_reference' => $this->permissionReference ?: null]);

        AuditLog::record('instrument.permission_recorded', $this->instrumentVersion);

        Flux::toast(variant: 'success', text: __('Permission record saved.'));
    }

    /**
     * Publish this draft and retire the previously active version.
     */
    public function activate(ActivateInstrumentVersion $activateInstrumentVersion): void
    {
        $this->authorize('manage-knowledge-base');

        $activateInstrumentVersion->handle($this->instrumentVersion, auth()->user());

        $this->instrumentVersion->refresh();

        Flux::modal('activate-version')->close();
        Flux::toast(variant: 'success', text: __('Version activated.'));
    }

    /**
     * Withdraw the active version so screening becomes unavailable (e.g. if permission is withdrawn).
     * Past results keep referring to it; screenings already in progress can still be submitted.
     */
    public function retire(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->instrumentVersion->status === VersionStatus::Active, 403);

        $this->instrumentVersion->update(['status' => VersionStatus::Retired]);

        AuditLog::record('instrument.retired', $this->instrumentVersion);

        Flux::modal('retire-version')->close();
        Flux::toast(text: __('Version retired. New screenings are unavailable until another version is activated.'));
    }

    /**
     * Delete an unused draft.
     */
    public function deleteDraft(): void
    {
        $this->authorize('manage-knowledge-base');

        abort_unless($this->instrumentVersion->isEditable(), 403);

        AuditLog::record('instrument.draft_deleted', $this->instrumentVersion);

        $this->instrumentVersion->delete();

        $this->redirectRoute('admin.instruments.index', navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $validator = app(InstrumentVersionValidator::class);

        $this->authorize('manage-knowledge-base');

        return view('livewire.admin.show-instrument', [
            'version' => $this->instrumentVersion,
            'items' => $this->instrumentVersion->items()->get(),
            'answerOptions' => AnswerValue::cases(),
            'directionOptions' => ScoringDirection::cases(),
            'problems' => $this->instrumentVersion->isEditable() ? $validator->problems($this->instrumentVersion) : [],
        ]);
    }
}
