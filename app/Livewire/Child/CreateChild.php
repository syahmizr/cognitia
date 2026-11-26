<?php

namespace App\Livewire\Child;

use App\Actions\Children\CreateChildProfile;
use App\Actions\Children\SwitchChild;
use App\Enums\ChildSex;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Create child profile')]
class CreateChild extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;

    public string $display_name = '';

    public string $date_of_birth = '';

    public string $sex = '';

    public string $care_setting = '';

    public string $developmental_notes = '';

    public bool $consent = false;

    /**
     * Redirect accounts that cannot be a child's parent (administrators).
     */
    public function mount(): void
    {
        if (! $this->user()->canJoinChild()) {
            $this->redirectRoute('dashboard', navigate: true);
        }
    }

    /**
     * Create the child profile with the user as primary parent.
     */
    public function save(CreateChildProfile $createChildProfile): void
    {
        $this->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:'.now()->subYears(12)->toDateString()],
            'sex' => ['nullable', Rule::enum(ChildSex::class)],
            'care_setting' => ['nullable', 'string', 'max:100'],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => __('You must give consent before Cognitia can store your child\'s information.'),
        ]);

        $child = $createChildProfile->handle($this->user(), [
            'display_name' => $this->display_name,
            'date_of_birth' => $this->date_of_birth,
            'sex' => $this->sex ?: null,
            'care_setting' => $this->care_setting ?: null,
            'developmental_notes' => $this->developmental_notes ?: null,
        ]);

        app(SwitchChild::class)->handle($this->user(), $child);

        $this->celebrate(__('Welcome! :name\'s profile is ready.', ['name' => $this->display_name]), redirecting: true);

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.child.create-child', [
            'sexes' => ChildSex::cases(),
        ]);
    }
}
