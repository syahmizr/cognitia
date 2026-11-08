<?php

namespace App\Livewire\Assessments;

use App\Models\Assessment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Screening result')]
class ShowAssessment extends Component
{
    public Assessment $assessment;

    /**
     * Authorize access to the screening result.
     */
    public function mount(Assessment $assessment): void
    {
        $this->authorize('view', $assessment);

        $this->assessment = $assessment;
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('view', $this->assessment);

        return view('livewire.assessments.show-assessment', [
            'assessment' => $this->assessment->load(['child', 'responses.checklistItem', 'completedBy']),
        ]);
    }
}
