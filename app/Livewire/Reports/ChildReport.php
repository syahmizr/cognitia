<?php

namespace App\Livewire\Reports;

use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Services\Reports\ChildReportBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Report for professionals')]
class ChildReport extends Component
{
    use ResolvesLinkedChild;

    public string $period = 'all';

    public bool $withAnswers = true;

    public bool $withObservations = true;

    /**
     * Only the parent may produce the consolidated report.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Render the component.
     */
    public function render(ChildReportBuilder $builder): View
    {
        $child = $this->linkedChild();

        $this->validate(['period' => [Rule::in(array_keys(ChildReportBuilder::PERIODS))]]);

        $data = $builder->build($child, $this->user(), $this->period, $this->withAnswers, $this->withObservations);

        return view('livewire.reports.child-report', [
            ...$data,
            'downloadUrl' => route('child.report.download', [
                'child' => $child->id,
                'period' => $this->period,
                'answers' => $this->withAnswers ? 1 : 0,
                'observations' => $this->withObservations ? 1 : 0,
            ]),
        ]);
    }
}
