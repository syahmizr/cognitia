<?php

namespace App\Livewire\Observations;

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Concerns\ResolvesLinkedChild;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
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
    public string $search = '';

    #[Url]
    public string $role = '';

    #[Url]
    public string $environment = '';

    #[Url]
    public string $sort = 'newest';

    /**
     * Ensure the user is linked to a child.
     */
    public function mount(): void
    {
        $this->authorize('view', $this->linkedChild());
    }

    /**
     * Return to the first page whenever a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'role', 'environment', 'sort'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Clear every filter.
     */
    public function clearFilters(): void
    {
        $this->reset('search', 'role', 'environment', 'sort');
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

        $query = $child->observationReports()->withCount('responses');

        if (! $isParent) {
            $query->where('observer_user_id', $user->id);
        } elseif (ChildMemberRole::tryFrom($this->role) !== null) {
            $query->where('observer_role', $this->role);
        }

        if (ObservationEnvironment::tryFrom($this->environment) !== null) {
            $query->where('environment', $this->environment);
        }

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';

            $query->where(fn (Builder $inner) => $inner
                ->where('content', 'like', $term)
                ->orWhere('environment_detail', 'like', $term)
                ->orWhere('observer_name', 'like', $term)
                ->orWhereHas('responses', fn (Builder $responses) => $responses->where('response', 'like', $term)));
        }

        $this->sort === 'oldest'
            ? $query->oldest('observed_on')->oldest('submitted_at')
            : $query->latest('observed_on')->latest('submitted_at');

        return view('livewire.observations.observation-index', [
            'child' => $child,
            'isParent' => $isParent,
            'reports' => $query->with('responses')->paginate(10),
            'roles' => ChildMemberRole::cases(),
            'environments' => ObservationEnvironment::cases(),
            'hasFilters' => $this->search !== '' || $this->role !== '' || $this->environment !== '' || $this->sort !== 'newest',
        ]);
    }
}
