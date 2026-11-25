<?php

namespace App\Livewire\Assessments;

use App\Enums\RiskLevel;
use App\Livewire\Concerns\ParsesDateFilters;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use App\Models\InstrumentVersion;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Assessment history')]
class AssessmentIndex extends Component
{
    use ParsesDateFilters;
    use ResolvesLinkedChild;

    #[Url]
    public string $sort = 'newest';

    #[Url]
    public string $risk = '';

    #[Url]
    public string $instrument = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    /**
     * Only the primary parent may view screening history.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Clear every filter.
     */
    public function resetFilters(): void
    {
        $this->reset('risk', 'instrument', 'from', 'to');
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();

        $completed = $child->assessments()->completed()->with(['followupResult', 'instrumentVersion'])->oldest('completed_at')->get();

        $riskLevel = RiskLevel::tryFrom($this->risk);
        $instrumentId = ctype_digit($this->instrument) ? (int) $this->instrument : null;
        $from = $this->parseDateFilter($this->from);
        $to = $this->parseDateFilter($this->to);

        $filtered = $completed
            ->filter(function (Assessment $assessment) use ($riskLevel, $instrumentId, $from, $to): bool {
                $completedOn = $assessment->completed_at?->toImmutable()->startOfDay();

                return ($riskLevel === null || $assessment->risk_level === $riskLevel)
                    && ($instrumentId === null || $assessment->instrument_version_id === $instrumentId)
                    && ($from === null || ($completedOn !== null && $completedOn->gte($from)))
                    && ($to === null || ($completedOn !== null && $completedOn->lte($to)));
            })
            ->values();

        // The score chart uses the M-CHAT-R bands, so only M-CHAT-R screenings are drawn on it.
        $mchatCompleted = $completed->filter(fn (Assessment $assessment): bool => ! $assessment->isAqChild())->values();

        return view('livewire.assessments.assessment-index', [
            'child' => $child,
            'totalCount' => $completed->count(),
            'mchatCount' => $mchatCompleted->count(),
            'assessments' => $this->sort === 'oldest' ? $filtered : $filtered->reverse()->values(),
            'isFiltered' => $riskLevel !== null || $instrumentId !== null || $from !== null || $to !== null,
            'riskLevels' => RiskLevel::cases(),
            'instruments' => InstrumentVersion::query()->whereIn('id', $completed->pluck('instrument_version_id')->unique())->get(),
            'chartItems' => $mchatCompleted->map(fn (Assessment $assessment): array => [
                'label' => $assessment->completed_at?->format('j M Y') ?? '',
                'value' => (int) $assessment->total_score,
                'detail' => $assessment->risk_level?->label().' · '.__(':age months', ['age' => $assessment->child_age_months]),
            ])->values()->all(),
            'draft' => $child->assessments()->inProgress()->withCount('responses')->first(),
        ]);
    }
}
