<?php

namespace App\Livewire\Assessments;

use App\Livewire\Concerns\ResolvesLinkedChild;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Assessment history')]
class AssessmentIndex extends Component
{
    use ResolvesLinkedChild;

    /**
     * Only the primary parent may view screening history.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();

        return view('livewire.assessments.assessment-index', [
            'child' => $child,
            'assessments' => $child->assessments()->latest('completed_at')->get(),
        ]);
    }
}
