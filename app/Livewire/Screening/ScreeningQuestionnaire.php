<?php

namespace App\Livewire\Screening;

use App\Actions\Screening\CompleteScreening;
use App\Enums\AnswerValue;
use App\Enums\VersionStatus;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('M-CHAT-R screening')]
class ScreeningQuestionnaire extends Component
{
    use ResolvesLinkedChild;

    /**
     * The parent's answers keyed by checklist item id.
     *
     * @var array<int, string>
     */
    public array $answers = [];

    #[Locked]
    public ?int $instrumentVersionId = null;

    #[Locked]
    public ?int $ruleSetId = null;

    /**
     * Only the primary parent completes the parent-report instrument.
     */
    public function mount(): void
    {
        $this->authorize('screen', $this->linkedChild());

        $this->instrumentVersionId = InstrumentVersion::active()?->id;
        $this->ruleSetId = RuleSet::active()?->id;
    }

    /**
     * Submit the completed questionnaire for scoring and inference.
     */
    public function submit(CompleteScreening $completeScreening): void
    {
        $child = $this->linkedChild();

        $this->authorize('screen', $child);

        [$instrument, $ruleSet] = $this->knowledgeBase();

        abort_if($instrument === null || $ruleSet === null, 503, __('Screening is not available at the moment.'));

        $itemIds = $instrument->items()->pluck('id')->all();

        $this->validate([
            'answers' => ['required', 'array'],
            ...collect($itemIds)->mapWithKeys(fn (int $id) => [
                "answers.{$id}" => ['required', Rule::enum(AnswerValue::class)],
            ])->all(),
        ], [
            'answers.*.required' => __('Please answer this question.'),
        ]);

        $assessment = $completeScreening->handle(
            $this->user(),
            $child,
            $instrument,
            $ruleSet,
            array_intersect_key($this->answers, array_flip($itemIds)),
        );

        $this->redirectRoute('assessments.show', $assessment, navigate: true);
    }

    /**
     * Resolve the instrument and rule set fixed at the time the form was opened.
     *
     * @return array{0: InstrumentVersion|null, 1: RuleSet|null}
     */
    private function knowledgeBase(): array
    {
        $instrument = $this->instrumentVersionId
            ? InstrumentVersion::query()->whereKey($this->instrumentVersionId)->where('status', '!=', VersionStatus::Draft)->first()
            : null;

        $ruleSet = $this->ruleSetId
            ? RuleSet::query()->whereKey($this->ruleSetId)->where('status', '!=', VersionStatus::Draft)->first()
            : null;

        return [$instrument, $ruleSet];
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();

        [$instrument, $ruleSet] = $this->knowledgeBase();

        $ageInMonths = $child->ageInMonths();

        return view('livewire.screening.screening-questionnaire', [
            'child' => $child,
            'instrument' => $instrument,
            'isAvailable' => $instrument !== null && $ruleSet !== null,
            'ageInMonths' => $ageInMonths,
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
            'items' => $instrument->items ?? collect(),
            'answerOptions' => AnswerValue::cases(),
            'answeredCount' => count(array_filter($this->answers)),
        ]);
    }
}
