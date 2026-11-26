<?php

namespace App\Livewire\Admin;

use App\Actions\Users\SetAccountSuspension;
use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Account administration. Shows account-level information only: whether an account
 * is linked to a child is shown, but never which child.
 */
#[Title('Users')]
class UserIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $role = '';

    #[Url]
    public string $status = '';

    /**
     * Return to the first page whenever a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'role', 'status'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Suspend or reactivate an account.
     */
    public function toggleSuspension(int $userId, SetAccountSuspension $setAccountSuspension): void
    {
        $this->authorize('manage-knowledge-base');

        /** @var User $admin */
        $admin = Auth::user();
        $account = User::findOrFail($userId);
        $suspend = ! $account->isSuspended();

        $setAccountSuspension->handle($account, $suspend, $admin);

        Flux::toast(variant: 'success', text: $suspend ? __(':name has been suspended.', ['name' => $account->name]) : __(':name has been reactivated.', ['name' => $account->name]));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        $query = User::query()->withCount('activeMemberships')->latest();

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(fn (Builder $inner) => $inner->where('name', 'like', $term)->orWhere('email', 'like', $term));
        }

        match (true) {
            $this->role === 'admin' => $query->where('is_admin', true),
            $this->role === 'unlinked' => $query->where('is_admin', false)->whereDoesntHave('activeMemberships'),
            ChildMemberRole::tryFrom($this->role) !== null => $query->whereHas('memberships', fn (Builder $memberships) => $memberships
                ->where('status', MembershipStatus::Active)
                ->where('role', $this->role)),
            default => null,
        };

        match ($this->status) {
            'active' => $query->whereNull('suspended_at'),
            'suspended' => $query->whereNotNull('suspended_at'),
            default => null,
        };

        return view('livewire.admin.user-index', [
            'users' => $query->paginate(15),
            'roles' => ChildMemberRole::cases(),
            'totals' => [
                'all' => User::count(),
                'suspended' => User::whereNotNull('suspended_at')->count(),
                'unverified' => User::whereNull('email_verified_at')->count(),
            ],
        ]);
    }
}
