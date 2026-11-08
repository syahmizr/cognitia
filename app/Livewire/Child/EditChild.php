<?php

namespace App\Livewire\Child;

use App\Actions\Children\DeleteChildProfile;
use App\Enums\ChildSex;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\AuditLog;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Child profile')]
class EditChild extends Component
{
    use ResolvesLinkedChild;

    public string $display_name = '';

    public string $date_of_birth = '';

    public string $sex = '';

    public string $care_setting = '';

    public string $developmental_notes = '';

    public string $confirmName = '';

    /**
     * Load the parent's child profile.
     */
    public function mount(): void
    {
        $child = $this->linkedChild();

        $this->authorize('viewFull', $child);

        $this->display_name = $child->display_name;
        $this->date_of_birth = $child->date_of_birth->toDateString();
        $this->sex = $child->sex->value ?? '';
        $this->care_setting = $child->care_setting ?? '';
        $this->developmental_notes = $child->developmental_notes ?? '';
    }

    /**
     * Update the child's personal information.
     */
    public function save(): void
    {
        $child = $this->linkedChild();

        $this->authorize('update', $child);

        $validated = $this->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:'.now()->subYears(12)->toDateString()],
            'sex' => ['nullable', Rule::enum(ChildSex::class)],
            'care_setting' => ['nullable', 'string', 'max:100'],
            'developmental_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $child->update(array_map(fn (mixed $value): mixed => $value === '' ? null : $value, $validated));

        AuditLog::record('child.updated', $child, $child->id, ['fields' => array_keys($child->getChanges())]);

        Flux::toast(variant: 'success', text: __('Child profile updated.'));
    }

    /**
     * Permanently delete the child profile and every related record.
     */
    public function deleteChild(DeleteChildProfile $deleteChildProfile): void
    {
        $child = $this->linkedChild();

        $this->authorize('delete', $child);

        $this->validate(['confirmName' => ['required', Rule::in([$child->display_name])]], [
            'confirmName.in' => __('Type the child\'s name exactly as shown to confirm.'),
        ]);

        $deleteChildProfile->handle($child, $this->user());

        Flux::toast(text: __('Child profile deleted.'));

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.child.edit-child', [
            'sexes' => ChildSex::cases(),
            'childName' => $this->linkedChild()->display_name,
        ]);
    }
}
