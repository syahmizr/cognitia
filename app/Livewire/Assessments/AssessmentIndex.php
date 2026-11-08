<?php

namespace App\Livewire\Assessments;

use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Assessment history')]
class AssessmentIndex extends Component
{
    use ResolvesLinkedChild;

    #[Url]
    public string $sort = 'newest';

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

        $completed = $child->assessments()->completed()->with('followupResult')->oldest('completed_at')->get();

        return view('livewire.assessments.assessment-index', [
            'child' => $child,
            'assessments' => $this->sort === 'oldest' ? $completed : $completed->reverse()->values(),
            'chartItems' => $completed->map(fn (Assessment $assessment): array => [
                'label' => $assessment->completed_at?->format('j M Y') ?? '',
                'value' => (int) $assessment->total_score,
                'detail' => $assessment->risk_level?->label().' · '.__(':age months', ['age' => $assessment->child_age_months]),
            ])->values()->all(),
            'draft' => $child->assessments()->inProgress()->withCount('responses')->first(),
        ]);
    }
}
