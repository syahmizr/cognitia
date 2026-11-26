<?php

namespace App\Livewire\Screening;

use App\Actions\Children\SwitchChild;
use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Enums\AnswerValue;
use App\Enums\LikertAnswer;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\ChecklistItem;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * One-question-at-a-time M-CHAT-R questionnaire. Every answer is saved to the
 * database immediately, so the parent can leave and resume later.
 */
#[Title('Screening')]
class ScreeningQuestionnaire extends Component
{
    use ResolvesLinkedChild;

    #[Locked]
    public int $assessmentId;

    /**
     * Zero-based position of the question on screen.
     */
    public int $position = 0;

    public bool $reviewing = false;

    /**
     * Load the draft screening and jump to the first unanswered question.
     */
    public function mount(Assessment $assessment): void
    {
        $this->assessmentId = $assessment->id;

        if ($assessment->isCompleted()) {
            $this->authorize('view', $assessment);
            $this->redirectRoute('assessments.show', $assessment, navigate: true);

            return;
        }

        $this->authorize('continue', $assessment);
        app(SwitchChild::class)->handle(Auth::user(), $assessment->child);

        $answered = $this->answers();
        $firstUnanswered = $this->items()->search(fn (ChecklistItem $item): bool => ! isset($answered[$item->id]));

        if ($firstUnanswered === false) {
            $this->reviewing = true;
        } else {
            $this->position = $firstUnanswered;
        }
    }

    /**
     * Save the answer to the current question and move to the next one.
     */
    public function answer(string $value, SaveScreeningAnswer $saveScreeningAnswer): void
    {
        $assessment = $this->assessment();

        $this->authorize('continue', $assessment);

        $this->validate(['position' => ['integer', 'min:0', 'max:'.($this->items()->count() - 1)]]);

        $format = $assessment->instrumentVersion->response_format;
        validator(['value' => $value], ['value' => ['required', Rule::in(array_map(fn ($option) => $option->value, $format->options()))]])->validate();

        $item = $this->items()->get($this->position);

        $saveScreeningAnswer->handle($assessment, $item->id, $format->parse($value));

        unset($this->answers);

        if ($this->position < $this->items()->count() - 1) {
            $this->position++;
        } else {
            $this->reviewing = true;
        }
    }

    /**
     * Go back to the previous question.
     */
    public function previous(): void
    {
        $this->reviewing = false;
        $this->position = max(0, $this->position - 1);
    }

    /**
     * Go forward to the next question.
     */
    public function next(): void
    {
        if ($this->position >= $this->items()->count() - 1) {
            $this->reviewing = true;

            return;
        }

        $this->position++;
    }

    /**
     * Jump to a specific question.
     */
    public function goTo(int $position): void
    {
        $this->reviewing = false;
        $this->position = max(0, min($position, $this->items()->count() - 1));
    }

    /**
     * Show the review page with every answer.
     */
    public function review(): void
    {
        $this->reviewing = true;
    }

    /**
     * Submit the completed screening for scoring and inference.
     */
    public function submit(CompleteScreening $completeScreening): void
    {
        $assessment = $this->assessment();

        $this->authorize('continue', $assessment);

        $completeScreening->handle($this->user(), $assessment);

        $this->redirectRoute('assessments.show', $assessment, navigate: true);
    }

    /**
     * Get the draft assessment being completed.
     */
    private function assessment(): Assessment
    {
        return Assessment::query()->with(['child', 'instrumentVersion'])->findOrFail($this->assessmentId);
    }

    /**
     * Get the instrument items in their official order.
     *
     * @return Collection<int, ChecklistItem>
     */
    #[Computed]
    public function items(): Collection
    {
        return $this->assessment()->instrumentVersion->items()->get()->values();
    }

    /**
     * Get the saved answers keyed by checklist item id.
     *
     * @return array<int, AnswerValue|LikertAnswer>
     */
    #[Computed]
    public function answers(): array
    {
        return AssessmentResponse::query()
            ->where('assessment_id', $this->assessmentId)
            ->get()
            ->filter(fn (AssessmentResponse $response): bool => $response->value() !== null)
            ->mapWithKeys(fn (AssessmentResponse $response) => [$response->checklist_item_id => $response->value()])
            ->all();
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $assessment = $this->assessment();
        $items = $this->items();
        $answers = $this->answers();

        return view('livewire.screening.screening-questionnaire', [
            'assessment' => $assessment,
            'child' => $assessment->child,
            'instrument' => $assessment->instrumentVersion,
            'items' => $items,
            'answers' => $answers,
            'current' => $items->get($this->position),
            'answeredCount' => count($answers),
            'answerOptions' => $assessment->instrumentVersion->response_format->options(),
        ]);
    }
}
