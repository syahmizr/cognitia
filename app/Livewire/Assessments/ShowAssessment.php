<?php

namespace App\Livewire\Assessments;

use App\Actions\Children\SwitchChild;
use App\Models\Assessment;
use App\Services\Screening\FollowupTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Screening result')]
class ShowAssessment extends Component
{
    /**
     * Observations recorded within this many days before the screening are shown as context.
     */
    private const OBSERVATION_WINDOW_DAYS = 90;

    public Assessment $assessment;

    /**
     * Authorize access to the screening result.
     */
    public function mount(Assessment $assessment): void
    {
        $this->authorize('view', $assessment);
        app(SwitchChild::class)->handle(Auth::user(), $assessment->child);

        $this->assessment = $assessment;

        if (! $assessment->isCompleted()) {
            $this->redirectRoute('screening.show', $assessment, navigate: true);
        }
    }

    /**
     * Render the component.
     */
    public function render(FollowupTracker $tracker): View
    {
        $this->authorize('view', $this->assessment);

        $assessment = $this->assessment->load([
            'child',
            'completedBy',
            'responses.checklistItem',
            'followupResult.itemResults.checklistItem',
        ]);

        $completedAt = $assessment->completed_at ?? now();

        $shared = [
            'assessment' => $assessment,
            // Scores are only ever compared with an earlier screening on the same instrument.
            'previous' => $assessment->child->assessments()
                ->completed()
                ->whereHas('instrumentVersion', fn ($query) => $query->where('code', $assessment->instrumentVersion->code))
                ->where('completed_at', '<', $completedAt)
                ->latest('completed_at')
                ->first(),
            'relatedObservations' => $assessment->child->observationReports()
                ->whereBetween('observed_on', [$completedAt->copy()->subDays(self::OBSERVATION_WINDOW_DAYS)->toDateString(), $completedAt->toDateString()])
                ->latest('observed_on')
                ->get(),
            'observationWindowDays' => self::OBSERVATION_WINDOW_DAYS,
        ];

        if ($assessment->isAqChild()) {
            return view('livewire.assessments.show-aq-child', $shared);
        }

        return view('livewire.assessments.show-assessment', [
            ...$shared,
            'followup' => $assessment->followupResult,
            'canRecordFollowup' => auth()->user()?->can('recordFollowup', $assessment) ?? false,
            'followupStatus' => $tracker->statusFor($assessment),
        ]);
    }
}
