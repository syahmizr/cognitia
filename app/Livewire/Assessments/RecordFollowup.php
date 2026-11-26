<?php

namespace App\Livewire\Assessments;

use App\Actions\Children\SwitchChild;
use App\Actions\Screening\RecordFollowupResults;
use App\Enums\FollowupItemResult;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Record Follow-Up results')]
class RecordFollowup extends Component
{
    use ResolvesLinkedChild;

    public Assessment $assessment;

    /**
     * PASS/FAIL result keyed by checklist item id.
     *
     * @var array<int, string>
     */
    public array $results = [];

    public string $interviewed_on = '';

    public string $interviewer_name = '';

    public bool $confirmed = false;

    /**
     * Only the parent may record the Follow-Up, once, for a medium-risk screening.
     */
    public function mount(Assessment $assessment): void
    {
        $this->authorize('recordFollowup', $assessment);
        app(SwitchChild::class)->handle(Auth::user(), $assessment->child);

        $this->assessment = $assessment;
        $this->interviewed_on = now()->toDateString();
    }

    /**
     * Store the results and infer the Follow-Up outcome.
     */
    public function save(RecordFollowupResults $recordFollowupResults): void
    {
        $this->authorize('recordFollowup', $this->assessment);

        $itemIds = $this->followedUpResponses()->pluck('checklist_item_id')->all();

        $this->validate([
            'interviewed_on' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$this->assessment->completed_at?->toDateString()],
            'interviewer_name' => ['nullable', 'string', 'max:255'],
            'confirmed' => ['accepted'],
            ...collect($itemIds)->mapWithKeys(fn (int $id) => ["results.{$id}" => ['required', Rule::enum(FollowupItemResult::class)]])->all(),
        ], [
            'results.*.required' => __('Select PASS or FAIL for this item.'),
            'confirmed.accepted' => __('Please confirm the results come from the professional\'s Follow-Up interview.'),
        ]);

        $recordFollowupResults->handle(
            $this->user(),
            $this->assessment,
            collect($itemIds)->mapWithKeys(fn (int $id) => [$id => FollowupItemResult::from($this->results[$id])])->all(),
            $this->interviewed_on,
            $this->interviewer_name ?: null,
        );

        $this->redirectRoute('assessments.show', $this->assessment, navigate: true);
    }

    /**
     * Get the responses (with items) that indicated risk and were followed up.
     *
     * @return Collection<int, AssessmentResponse>
     */
    private function followedUpResponses(): Collection
    {
        return $this->assessment->responses()
            ->where('is_risk', true)
            ->with('checklistItem')
            ->get()
            ->sortBy('checklistItem.item_number')
            ->values();
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.assessments.record-followup', [
            'responses' => $this->followedUpResponses(),
            'options' => FollowupItemResult::cases(),
        ]);
    }
}
