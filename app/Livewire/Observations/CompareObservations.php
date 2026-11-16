<?php

namespace App\Livewire\Observations;

use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Services\Observations\ObservationComparison;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Compare observations')]
class CompareObservations extends Component
{
    use ResolvesLinkedChild;

    /**
     * Period options in days ('all' = every observation).
     */
    public const PERIODS = ['30' => 30, '90' => 90, '180' => 180, 'all' => null];

    #[Url]
    public string $period = '90';

    /**
     * Only the parent sees every observer's records side by side.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Render the component.
     */
    public function render(ObservationComparison $comparison): View
    {
        $child = $this->linkedChild();
        $days = array_key_exists($this->period, self::PERIODS) ? self::PERIODS[$this->period] : 90;

        return view('livewire.observations.compare-observations', [
            'child' => $child,
            'comparison' => $comparison->for($child, $days === null ? null : now()->subDays($days)->toDateString()),
        ]);
    }
}
