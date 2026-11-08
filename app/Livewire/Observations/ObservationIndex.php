<?php

namespace App\Livewire\Observations;

use App\Enums\ChildMemberRole;
use App\Livewire\Concerns\ResolvesLinkedChild;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Observations')]
class ObservationIndex extends Component
{
    use ResolvesLinkedChild;
    use WithPagination;

    #[Url]
    public string $role = '';

    /**
     * Ensure the user is linked to a child.
     */
    public function mount(): void
    {
        $this->authorize('view', $this->linkedChild());
    }

    /**
     * Reset pagination when the filter changes.
     */
    public function updatedRole(): void
    {
        $this->validate(['role' => ['nullable', Rule::enum(ChildMemberRole::class)]]);

        $this->resetPage();
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();
        $user = $this->user();
        $isParent = $user->isParentOf($child);

        $query = $child->observationReports()->with('supersedes')->latest('observed_on')->latest('submitted_at');

        if (! $isParent) {
            $query->where('observer_user_id', $user->id);
        } elseif (ChildMemberRole::tryFrom($this->role) !== null) {
            $query->where('observer_role', $this->role);
        }

        return view('livewire.observations.observation-index', [
            'child' => $child,
            'isParent' => $isParent,
            'reports' => $query->paginate(10),
            'roles' => ChildMemberRole::cases(),
        ]);
    }
}
