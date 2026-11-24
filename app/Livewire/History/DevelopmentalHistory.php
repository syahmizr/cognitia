<?php

namespace App\Livewire\History;

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Concerns\ParsesDateFilters;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Services\History\DevelopmentalTimeline;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Journey')]
class DevelopmentalHistory extends Component
{
    use ParsesDateFilters;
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

    #[Url]
    public string $environment = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    /**
     * Only the parent may review the child's full history.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Show every kind of record again and clear the other filters.
     */
    public function resetFilters(): void
    {
        $this->kinds = DevelopmentalTimeline::KINDS;
        $this->reset('observer', 'environment', 'from', 'to');
    }

    /**
     * Render the component.
     */
    public function render(DevelopmentalTimeline $timeline): View
    {
        $child = $this->linkedChild();

        $kinds = array_values(array_intersect($this->kinds, DevelopmentalTimeline::KINDS));
        $role = ChildMemberRole::tryFrom($this->observer)?->value;
        $environment = ObservationEnvironment::tryFrom($this->environment)?->value;
        $from = $this->parseDateFilter($this->from);
        $to = $this->parseDateFilter($this->to)?->endOfDay();

        $entries = $timeline->for($child, $kinds, $role)
            ->filter(fn (array $entry): bool => ($environment === null || $entry['environment'] === $environment)
                && ($from === null || $entry['date']->greaterThanOrEqualTo($from))
                && ($to === null || $entry['date']->lessThanOrEqualTo($to)))
            ->values();

        return view('livewire.history.developmental-history', [
            'child' => $child,
            'entriesByMonth' => $entries->groupBy(fn (array $entry) => $entry['date']->format('Y-m')),
            'kindCounts' => $entries->countBy('kind')->all(),
            'count' => $entries->count(),
            'roleCounts' => $entries->where('kind', 'observation')->countBy('role')->all(),
            'isFiltered' => count($kinds) !== count(DevelopmentalTimeline::KINDS) || $role !== null || $environment !== null || $from !== null || $to !== null,
            'kindLabels' => [
                'screening' => __('Screenings'),
                'followup' => __('Follow-Up results'),
                'observation' => __('Observations'),
                'appointment' => __('Appointments'),
                'profile' => __('Profile'),
            ],
            'roles' => ChildMemberRole::cases(),
            'environments' => ObservationEnvironment::cases(),
        ]);
    }
}
