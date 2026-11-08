<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\ObservationPrompt;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Manage the structured, non-scored prompts used in supplementary observations.
 * Existing reports keep a copy of each prompt, so edits never change past reports.
 */
#[Title('Observation prompts')]
class ObservationPromptIndex extends Component
{
    public ?int $editingId = null;

    public string $area = '';

    public string $prompt = '';

    public string $help_text = '';

    public int $sort_order = 100;

    /**
     * Open the editor for a new prompt.
     */
    public function create(): void
    {
        $this->reset('editingId', 'area', 'prompt', 'help_text');
        $this->resetValidation();
        $this->sort_order = (int) (ObservationPrompt::max('sort_order') ?? 0) + 10;

        Flux::modal('edit-prompt')->show();
    }

    /**
     * Open the editor for an existing prompt.
     */
    public function edit(int $promptId): void
    {
        $prompt = ObservationPrompt::findOrFail($promptId);

        $this->resetValidation();
        $this->editingId = $prompt->id;
        $this->area = $prompt->area;
        $this->prompt = $prompt->prompt;
        $this->help_text = $prompt->help_text ?? '';
        $this->sort_order = $prompt->sort_order;

        Flux::modal('edit-prompt')->show();
    }

    /**
     * Create or update the prompt.
     */
    public function save(): void
    {
        $this->authorize('manage-knowledge-base');

        $validated = $this->validate([
            'area' => ['required', 'string', 'max:100'],
            'prompt' => ['required', 'string', 'max:500'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
        ]);

        $validated['help_text'] = $validated['help_text'] ?: null;

        $prompt = $this->editingId
            ? tap(ObservationPrompt::findOrFail($this->editingId))->update($validated)
            : ObservationPrompt::create($validated);

        AuditLog::record($this->editingId ? 'observation_prompt.updated' : 'observation_prompt.created', $prompt);

        Flux::modal('edit-prompt')->close();
        Flux::toast(variant: 'success', text: __('Prompt saved.'));
    }

    /**
     * Show or hide a prompt on the observation form.
     */
    public function toggleActive(int $promptId): void
    {
        $this->authorize('manage-knowledge-base');

        $prompt = ObservationPrompt::findOrFail($promptId);
        $prompt->update(['is_active' => ! $prompt->is_active]);

        AuditLog::record($prompt->is_active ? 'observation_prompt.activated' : 'observation_prompt.deactivated', $prompt);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        return view('livewire.admin.observation-prompt-index', [
            'prompts' => ObservationPrompt::query()->withCount('responses')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
