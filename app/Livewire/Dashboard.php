<?php

namespace App\Livewire;

use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Members\RevokeMembership;
use App\Enums\InvitationStatus;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ChildInvitation;
use App\Models\InstrumentVersion;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    use ResolvesLinkedChild;

    public bool $acknowledged = false;

    /**
     * Accept an invitation addressed to the user's verified email address.
     */
    public function acceptInvitation(int $invitationId, AcceptInvitation $acceptInvitation): void
    {
        $this->validate(['acknowledged' => ['accepted']], [
            'acknowledged.accepted' => __('Please confirm the privacy acknowledgement.'),
        ]);

        $invitation = ChildInvitation::query()
            ->where('email', mb_strtolower($this->user()->email))
            ->findOrFail($invitationId);

        $acceptInvitation->handle($this->user(), $invitation);

        Flux::toast(variant: 'success', text: __('Invitation accepted.'));

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Let an external observer end their own access to the child.
     */
    public function leaveChild(RevokeMembership $revokeMembership): void
    {
        $membership = $this->user()->activeMembership;

        abort_if($membership === null || $membership->isParent(), 403);

        $revokeMembership->handle($membership, $this->user());

        Flux::toast(text: __('You no longer have access to this child.'));

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Render the role-aware dashboard.
     */
    public function render(): View
    {
        $user = $this->user();
        $membership = $user->activeMembership?->load('child');
        $child = $membership?->child;

        $data = [
            'membership' => $membership,
            'child' => $child,
            'pendingInvitations' => collect(),
        ];

        if ($child === null) {
            $data['pendingInvitations'] = ChildInvitation::query()
                ->with(['child', 'inviter'])
                ->where('email', mb_strtolower($user->email))
                ->where('status', InvitationStatus::Pending)
                ->where('expires_at', '>', now())
                ->latest()
                ->get();

            return view('livewire.dashboard', $data);
        }

        $instrument = InstrumentVersion::active();

        $data['ageInMonths'] = $child->ageInMonths();
        $data['instrument'] = $instrument;
        $data['isEligible'] = $instrument?->acceptsAge($data['ageInMonths']) ?? false;

        if ($membership->isParent()) {
            $data['latestAssessment'] = $child->assessments()->latest('completed_at')->first();
            $data['assessmentCount'] = $child->assessments()->count();
            $data['observationCount'] = $child->observationReports()->count();
            $data['observerCount'] = $child->activeMembers()->count() - 1;
            $data['pendingInvitationCount'] = $child->invitations()
                ->where('status', InvitationStatus::Pending)
                ->where('expires_at', '>', now())
                ->count();
            $data['recentObservations'] = $child->observationReports()->latest('submitted_at')->limit(5)->get();
        } else {
            $data['observationCount'] = $child->observationReports()->where('observer_user_id', $user->id)->count();
            $data['recentObservations'] = $child->observationReports()
                ->where('observer_user_id', $user->id)
                ->latest('submitted_at')
                ->limit(5)
                ->get();
        }

        return view('livewire.dashboard', $data);
    }
}
