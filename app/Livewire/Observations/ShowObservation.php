<?php

namespace App\Livewire\Observations;

use App\Actions\Children\SwitchChild;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ObservationReport;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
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
        app(SwitchChild::class)->handle(Auth::user(), $observationReport->child);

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
