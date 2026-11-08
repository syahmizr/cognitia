<?php

namespace App\Livewire\Observations;

use App\Actions\Observations\SubmitObservation;
use App\Enums\ObservationEnvironment;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ObservationReport;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('New observation')]
class CreateObservation extends Component
{
    use ResolvesLinkedChild;

    public string $observed_on = '';

    public string $environment = '';

    public string $environment_detail = '';

    public string $content = '';

    #[Locked]
    public ?int $amendsId = null;

    /**
     * Prepare the form, optionally as an amendment of the user's own report.
     */
    public function mount(): void
    {
        $child = $this->linkedChild();

        $this->authorize('view', $child);

        $this->observed_on = now()->toDateString();

        $amendsId = request()->integer('amend');

        if ($amendsId > 0) {
            $original = ObservationReport::findOrFail($amendsId);

            $this->authorize('amend', $original);

            $this->amendsId = $original->id;
            $this->observed_on = $original->observed_on->toDateString();
            $this->environment = $original->environment->value;
            $this->environment_detail = $original->environment_detail ?? '';
            $this->content = $original->content;
        }
    }

    /**
     * Submit the observation.
     */
    public function save(SubmitObservation $submitObservation): void
    {
        $child = $this->linkedChild();

        $this->validate([
            'observed_on' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$child->date_of_birth->toDateString()],
            'environment' => ['required', Rule::enum(ObservationEnvironment::class)],
            'environment_detail' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $original = $this->amendsId ? ObservationReport::findOrFail($this->amendsId) : null;

        if ($original !== null) {
            $this->authorize('amend', $original);
        }

        $report = $submitObservation->handle($this->user(), [
            'observed_on' => $this->observed_on,
            'environment' => $this->environment,
            'environment_detail' => $this->environment_detail ?: null,
            'content' => $this->content,
        ], $original);

        Flux::toast(variant: 'success', text: __('Observation submitted.'));

        $this->redirectRoute('observations.show', $report, navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.observations.create-observation', [
            'child' => $this->linkedChild(),
            'environments' => ObservationEnvironment::cases(),
        ]);
    }
}
