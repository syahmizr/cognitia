<?php

namespace App\Livewire\Observations;

use App\Actions\Children\SwitchChild;
use App\Actions\Observations\SubmitObservation;
use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ObservationPrompt;
use App\Models\ObservationReport;
use App\Models\ObservationResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('New observation')]
class CreateObservation extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;
    use WithFileUploads;

    public string $observed_on = '';

    public string $environment = '';

    public string $environment_detail = '';

    /**
     * Free-text answers keyed by observation prompt id.
     *
     * @var array<int, string>
     */
    public array $responses = [];

    public string $content = '';

    /**
     * How the observer records what they saw: in writing, or as a voice note.
     */
    public string $mode = 'written';

    /**
     * The voice note, when the observer chose to record one: the observer describing, in their own
     * words, what the child did.
     *
     * @var TemporaryUploadedFile|null
     */
    public $voiceNote = null;

    public ?int $voiceNoteSeconds = null;

    #[Locked]
    public ?int $amendsId = null;

    /**
     * The audio formats browsers record in.
     */
    public const VOICE_NOTE_TYPES = 'audio/webm,video/webm,audio/ogg,audio/mp4,video/mp4,audio/x-m4a,audio/mpeg,audio/wav,audio/x-wav';

    /**
     * The longest voice note accepted, in seconds, and its largest size in kilobytes.
     */
    public const VOICE_NOTE_MAX_SECONDS = 180;

    public const VOICE_NOTE_MAX_KB = 10240;

    /**
     * Prepare the form, optionally as an amendment of the user's own report.
     */
    public function mount(SwitchChild $switchChild): void
    {
        $amendsId = request()->integer('amend');

        // An amendment belongs to the original report's child, whichever child is current.
        if ($amendsId > 0) {
            $original = ObservationReport::query()->findOrFail($amendsId);
            $this->authorize('amend', $original);
            $switchChild->handle($this->user(), $original->child);
            $this->linkedChildId = $original->child_profile_id;
        }

        $child = $this->linkedChild();

        $this->authorize('view', $child);

        $this->observed_on = now()->toDateString();
        $this->environment = match ($this->linkedMembership()->role) {
            ChildMemberRole::Educator => ObservationEnvironment::ChildcareSchool->value,
            ChildMemberRole::Parent, ChildMemberRole::Caregiver => ObservationEnvironment::Home->value,
            default => '',
        };

        // A moment chosen on the observer's home page arrives as a suggested activity.
        $this->environment_detail = mb_substr(request()->string('activity')->trim()->toString(), 0, 100);

        if ($amendsId > 0) {
            $original = ObservationReport::with('responses')->findOrFail($amendsId);

            $this->authorize('amend', $original);

            $this->amendsId = $original->id;
            $this->observed_on = $original->observed_on->toDateString();
            $this->environment = $original->environment->value;
            $this->environment_detail = $original->environment_detail ?? '';
            $this->content = $original->content ?? '';
            $this->responses = $original->responses
                ->filter(fn (ObservationResponse $response): bool => $response->observation_prompt_id !== null)
                ->mapWithKeys(fn (ObservationResponse $response) => [(int) $response->observation_prompt_id => $response->response])
                ->all();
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
            'responses' => ['array'],
            'responses.*' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'string', 'max:5000'],
            'mode' => ['required', Rule::in(['written', 'voice'])],
            'voiceNote' => ['exclude_unless:mode,voice', 'required', 'file', 'mimetypes:'.self::VOICE_NOTE_TYPES, 'max:'.self::VOICE_NOTE_MAX_KB],
            'voiceNoteSeconds' => ['nullable', 'integer', 'min:1', 'max:'.(self::VOICE_NOTE_MAX_SECONDS + 5)],
        ], [
            'voiceNote.required' => __('Record your voice note before sending, or choose to write your observation instead.'),
            'voiceNote.mimetypes' => __('The voice note could not be read. Please record it again.'),
            'voiceNote.max' => __('The voice note is too long. Keep it under three minutes.'),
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
        ], $this->mode === 'written' ? $this->responses : [], $original, $child,
            $this->mode === 'voice' ? $this->voiceNote : null,
            $this->mode === 'voice' ? $this->voiceNoteSeconds : null);

        $this->celebrate(__('Saved. Your note is now part of :name\'s Journey.', ['name' => $report->child->display_name]), redirecting: true);

        $this->redirectRoute('observations.show', $report, navigate: true);
    }

    /**
     * Switching to writing discards any recording, so a voice note is never sent by accident.
     */
    public function updatedMode(string $value): void
    {
        if ($value !== 'voice') {
            $this->removeVoiceNote();
        }
    }

    /**
     * Discard the recorded voice note before submitting.
     */
    public function removeVoiceNote(): void
    {
        $this->voiceNote?->delete();
        $this->reset('voiceNote', 'voiceNoteSeconds');
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.observations.create-observation', [
            'child' => $this->linkedChild(),
            'environments' => ObservationEnvironment::cases(),
            'prompts' => ObservationPrompt::query()->activeInOrder()->get(),
        ]);
    }
}
