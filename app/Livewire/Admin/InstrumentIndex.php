<?php

namespace App\Livewire\Admin;

use App\Actions\KnowledgeBase\CreateInstrumentDraft;
use App\Models\InstrumentVersion;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Screening instruments')]
class InstrumentIndex extends Component
{
    public ?int $sourceId = null;

    public string $versionLabel = '';

    /**
     * Prepare the "new draft" modal for the given source version.
     */
    public function prepareDraft(int $sourceId): void
    {
        $this->sourceId = InstrumentVersion::findOrFail($sourceId)->id;
        $this->versionLabel = '';

        Flux::modal('create-draft')->show();
    }

    /**
     * Create an editable draft by copying the chosen version.
     */
    public function createDraft(CreateInstrumentDraft $createInstrumentDraft): void
    {
        $this->authorize('manage-knowledge-base');

        $source = InstrumentVersion::findOrFail($this->sourceId);

        $this->validate([
            'versionLabel' => [
                'required', 'string', 'max:100',
                Rule::unique('instrument_versions', 'version_label')->where('code', $source->code)->where('language', $source->language),
            ],
        ]);

        $draft = $createInstrumentDraft->handle($source, $this->versionLabel, auth()->user());

        Flux::toast(variant: 'success', text: __('Draft created.'));

        $this->redirectRoute('admin.instruments.show', $draft, navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        return view('livewire.admin.instrument-index', [
            'versions' => InstrumentVersion::query()->withCount('assessments')->latest()->get(),
        ]);
    }
}
