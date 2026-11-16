<?php

namespace App\Livewire\Screening;

use App\Actions\Screening\DiscardScreening;
use App\Actions\Screening\StartScreening;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('M-CHAT-R screening')]
class ScreeningOverview extends Component
{
    use ResolvesLinkedChild;

    public bool $confirmed = false;

    /**
     * Only the primary parent completes the parent-report instrument.
     */
    public function mount(): void
    {
        $this->authorize('screen', $this->linkedChild());
    }

    /**
     * Start a new screening (or resume the unfinished one) after the parent confirms the instructions.
     */
    public function start(StartScreening $startScreening): void
    {
        $child = $this->linkedChild();

        $this->authorize('screen', $child);

        $hasDraft = $child->assessments()->inProgress()->exists();

        if (! $hasDraft) {
            $this->validate(['confirmed' => ['accepted']], [
                'confirmed.accepted' => __('Please confirm before starting the screening.'),
            ]);
        }

        $assessment = $startScreening->handle($this->user(), $child);

        $this->redirectRoute('screening.show', $assessment, navigate: true);
    }

    /**
     * Discard the unfinished draft screening.
     */
    public function discard(DiscardScreening $discardScreening): void
    {
        $child = $this->linkedChild();

        $this->authorize('screen', $child);

        $draft = $child->assessments()->inProgress()->firstOrFail();

        $discardScreening->handle($draft, $this->user());

        Flux::modal('discard-draft')->close();
        Flux::toast(text: __('The unfinished screening was discarded.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();
        $instrument = InstrumentVersion::active();
        $ageInMonths = $child->ageInMonths();
        $draft = $child->assessments()->inProgress()->withCount('responses')->latest('id')->first();
        $previous = $child->assessments()->completed()->with('followupResult')->latest('completed_at')->get();

        return view('livewire.screening.screening-overview', [
            'window' => $instrument?->eligibilityWindowFor($child),
            'previous' => $previous,
            'daysSinceLast' => $previous->first()?->completed_at ? (int) $previous->first()->completed_at->diffInDays(now()) : null,
            'child' => $child,
            'instrument' => $instrument,
            'itemCount' => $instrument?->items()->count() ?? 0,
            'isAvailable' => $instrument !== null && RuleSet::active() !== null,
            'ageInMonths' => $ageInMonths,
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
            'draft' => $draft,
            'lastCompleted' => $child->assessments()->completed()->latest('completed_at')->first(),
        ]);
    }
}
