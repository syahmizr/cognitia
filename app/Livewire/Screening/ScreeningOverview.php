<?php

namespace App\Livewire\Screening;

use App\Actions\Screening\DiscardScreening;
use App\Actions\Screening\StartScreening;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Services\Screening\ScreeningInstruments;
use App\Support\AqChild;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The screening start page. Works out which instrument fits the child's age (the M-CHAT-R
 * for toddlers, the AQ-Child for school-age children), lets the parent choose the M-CHAT-R
 * questionnaire language, and never offers an instrument outside its age range.
 */
#[Title('Screening')]
class ScreeningOverview extends Component
{
    use ResolvesLinkedChild;

    public bool $confirmed = false;

    /**
     * The questionnaire language chosen for the M-CHAT-R ("ms" or "en").
     */
    public string $language = 'ms';

    /**
     * Only the primary parent completes the parent-report instrument.
     */
    public function mount(): void
    {
        $this->authorize('screen', $this->linkedChild());

        $languages = InstrumentVersion::activeVersionsOf(InstrumentVersion::MCHAT_R)->pluck('language');
        $this->language = $languages->contains(app()->getLocale()) ? app()->getLocale() : ($languages->first() ?? 'ms');
    }

    /**
     * Start a new screening with the instrument that fits the child's age (or resume the
     * unfinished one) after the parent confirms the instructions.
     */
    public function start(StartScreening $startScreening): void
    {
        $child = $this->linkedChild();

        $this->authorize('screen', $child);

        $hasDraft = $child->assessments()->inProgress()->exists();
        $code = $this->instrumentCodeForAge($child->ageInMonths());

        if (! $hasDraft) {
            // The language choice applies to the M-CHAT-R only; the AQ-Child is in Bahasa Melayu only.
            $this->validate([
                'confirmed' => ['accepted'],
                'language' => $code === InstrumentVersion::MCHAT_R
                    ? [Rule::in(InstrumentVersion::activeVersionsOf($code)->pluck('language')->all() ?: ['ms'])]
                    : ['nullable'],
            ], [
                'confirmed.accepted' => __('Please confirm before starting the screening.'),
            ]);
        }

        $assessment = $startScreening->handle($this->user(), $child, $code, $code === InstrumentVersion::MCHAT_R ? $this->language : 'ms');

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
     * The instrument whose age range includes the child, defaulting to the M-CHAT-R.
     */
    private function instrumentCodeForAge(int $ageInMonths): string
    {
        return app(ScreeningInstruments::class)->codeForAge($ageInMonths) ?? InstrumentVersion::MCHAT_R;
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();
        $ageInMonths = $child->ageInMonths();

        $mchatVersions = InstrumentVersion::activeVersionsOf(InstrumentVersion::MCHAT_R);
        $mchat = $mchatVersions->firstWhere('language', $this->language) ?? $mchatVersions->first();
        $aqChild = InstrumentVersion::active(InstrumentVersion::AQ_CHILD);
        $aqPrepared = $aqChild === null && InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->exists();

        $code = $this->instrumentCodeForAge($ageInMonths);
        $instrument = $code === InstrumentVersion::AQ_CHILD ? $aqChild : $mchat;

        $draft = $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->latest('id')->first();
        $previous = $child->assessments()->completed()->with(['followupResult', 'instrumentVersion'])->latest('completed_at')->get();

        return view('livewire.screening.screening-overview', [
            'child' => $child,
            'ageInMonths' => $ageInMonths,
            'code' => $code,
            'instrument' => $instrument,
            'mchat' => $mchat,
            'mchatVersions' => $mchatVersions,
            'aqChild' => $aqChild,
            'aqPrepared' => $aqPrepared,
            'aqFrom' => app(ScreeningInstruments::class)->ageRange(InstrumentVersion::AQ_CHILD)[0],
            'aqTo' => app(ScreeningInstruments::class)->ageRange(InstrumentVersion::AQ_CHILD)[1],
            'aqItemCount' => $aqChild?->items()->count() ?? AqChild::ITEM_COUNT,
            'window' => $instrument?->eligibilityWindowFor($child),
            'mchatWindow' => $mchat?->eligibilityWindowFor($child),
            'previous' => $previous,
            'daysSinceLast' => $previous->first()?->completed_at ? (int) $previous->first()->completed_at->diffInDays(now()) : null,
            'itemCount' => $draft?->instrumentVersion->items()->count() ?? $instrument?->items()->count() ?? 0,
            'isAvailable' => $instrument !== null && ($code === InstrumentVersion::AQ_CHILD || RuleSet::active() !== null),
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
            'isMchatEligible' => $mchat?->acceptsAge($ageInMonths) ?? false,
            'draft' => $draft,
            'lastCompleted' => $previous->first(),
        ]);
    }
}
