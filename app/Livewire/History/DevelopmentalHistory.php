<?php

namespace App\Livewire\History;

use App\Enums\ChildMemberRole;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Services\History\DevelopmentalTimeline;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Developmental history')]
class DevelopmentalHistory extends Component
{
    use ResolvesLinkedChild;

    /**
     * The kinds of record shown.
     *
     * @var array<int, string>
     */
    #[Url]
    public array $kinds = DevelopmentalTimeline::KINDS;

    #[Url]
    public string $observer = '';

    /**
     * Only the parent may review the child's full history.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Render the component.
     */
    public function render(DevelopmentalTimeline $timeline): View
    {
        $child = $this->linkedChild();

        $kinds = array_values(array_intersect($this->kinds, DevelopmentalTimeline::KINDS));
        $role = ChildMemberRole::tryFrom($this->observer)?->value;

        $entries = $timeline->for($child, $kinds, $role);

        return view('livewire.history.developmental-history', [
            'child' => $child,
            'entriesByYear' => $entries->groupBy(fn (array $entry) => $entry['date']->format('Y')),
            'count' => $entries->count(),
            'kindLabels' => [
                'screening' => __('Screenings'),
                'followup' => __('Follow-Up results'),
                'observation' => __('Observations'),
                'appointment' => __('Appointments'),
                'profile' => __('Profile'),
            ],
            'roles' => ChildMemberRole::cases(),
        ]);
    }
}
