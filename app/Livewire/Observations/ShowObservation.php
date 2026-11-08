<?php

namespace App\Livewire\Observations;

use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ObservationReport;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Observation')]
class ShowObservation extends Component
{
    use ResolvesLinkedChild;

    public ObservationReport $observationReport;

    /**
     * Authorize access to the observation.
     */
    public function mount(ObservationReport $observationReport): void
    {
        $this->authorize('view', $observationReport);

        $this->observationReport = $observationReport;
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('view', $this->observationReport);

        $report = $this->observationReport->load(['supersedes', 'amendments', 'child', 'responses']);

        return view('livewire.observations.show-observation', [
            'report' => $report,
            'canAmend' => $this->user()->can('amend', $report),
        ]);
    }
}
