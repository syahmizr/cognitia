<?php

namespace App\Livewire\Child;

use App\Actions\Invitations\CancelInvitation;
use App\Actions\Invitations\InviteObserver;
use App\Actions\Members\RevokeMembership;
use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Manage access')]
class ManageMembers extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;

    public string $email = '';

    public string $role = '';

    public string $relationship_label = '';

    /**
     * Only the primary parent may manage access to the child.
     */
    public function mount(): void
    {
        $this->authorize('manageMembers', $this->linkedChild());
    }

    /**
     * Send an invitation to an external observer.
     */
    public function invite(InviteObserver $inviteObserver): void
    {
        $child = $this->linkedChild();

        $this->authorize('manageMembers', $child);

        $validated = $this->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'role' => ['required', Rule::in(array_map(fn (ChildMemberRole $role) => $role->value, ChildMemberRole::invitable()))],
            'relationship_label' => ['nullable', 'string', 'max:100'],
        ]);

        $inviteObserver->handle(
            $this->user(),
            $child,
            $validated['email'],
            ChildMemberRole::from($validated['role']),
            $validated['relationship_label'] ?: null,
        );

        $this->reset('email', 'role', 'relationship_label');

        Flux::modal('invite-observer')->close();
        $this->celebrate(__('Invitation sent. We will let you know when they join.'));
    }

    /**
     * Cancel a pending invitation sent for the parent's child.
     */
    public function cancelInvitation(int $invitationId, CancelInvitation $cancelInvitation): void
    {
        $child = $this->linkedChild();

        $this->authorize('manageMembers', $child);

        $cancelInvitation->handle($child->invitations()->findOrFail($invitationId), $this->user());

        Flux::toast(text: __('Invitation cancelled.'));
    }

    /**
     * Revoke an observer's access to the parent's child.
     */
    public function revokeMember(int $membershipId, RevokeMembership $revokeMembership): void
    {
        $child = $this->linkedChild();

        $this->authorize('manageMembers', $child);

        $membership = $child->activeMembers()
            ->where('role', '!=', ChildMemberRole::Parent)
            ->findOrFail($membershipId);

        $revokeMembership->handle($membership, $this->user());

        Flux::toast(text: __('Access revoked.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();
        $invitations = $child->invitations()->latest()->limit(20)->get();

        return view('livewire.child.manage-members', [
            'child' => $child,
            'activity' => $child->observationReports()
                ->selectRaw('observer_user_id, max(submitted_at) as last_submitted_at, count(*) as reports')
                ->groupBy('observer_user_id')
                ->get()
                ->keyBy('observer_user_id'),
            'statusCounts' => $invitations->countBy(fn ($invitation) => $invitation->effectiveStatus()->value)->all(),
            'activeObservers' => $child->activeMembers()
                ->with('user')
                ->where('role', '!=', ChildMemberRole::Parent)
                ->oldest('joined_at')
                ->get(),
            'formerObservers' => $child->members()
                ->with(['user'])
                ->where('status', MembershipStatus::Revoked)
                ->latest('revoked_at')
                ->get(),
            'invitations' => $invitations,
            'roles' => ChildMemberRole::invitable(),
        ]);
    }
}
