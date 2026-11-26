<?php

namespace App\Livewire\Family;

use App\Actions\Children\SwitchChild;
use App\Actions\Invitations\AcceptInvitation;
use App\Enums\InvitationStatus;
use App\Livewire\Concerns\Celebrates;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\User;
use App\Services\Home\NextStep;
use App\Services\Screening\ScreeningInstruments;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Every child the account is linked to, each with its own age, instrument and next step. A card
 * only ever shows that child's own records; nothing is combined across siblings.
 *
 * @phpstan-import-type NextStepData from NextStep
 */
#[Title('Your family')]
class FamilyOverview extends Component
{
    use Celebrates;

    public bool $acknowledged = false;

    /**
     * Accept an invitation to another child, addressed to the user's verified email address.
     */
    public function acceptInvitation(int $invitationId, AcceptInvitation $acceptInvitation, SwitchChild $switchChild): void
    {
        $this->validate(['acknowledged' => ['accepted']], [
            'acknowledged.accepted' => __('Please confirm the privacy acknowledgement.'),
        ]);

        $invitation = ChildInvitation::query()
            ->where('email', mb_strtolower($this->user()->email))
            ->findOrFail($invitationId);

        $membership = $acceptInvitation->handle($this->user(), $invitation);
        $switchChild->handle($this->user(), $membership->child);

        $this->celebrate(__('You\'re in! Thank you for helping this family.'), redirecting: true);

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Render the component.
     */
    public function render(NextStep $nextStep, ScreeningInstruments $instruments): View
    {
        $user = $this->user();

        $memberships = $user->activeMemberships()
            ->with('child')
            ->orderByRaw("CASE WHEN role = 'parent' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();

        return view('livewire.family.family-overview', [
            'parentCards' => $this->cards($memberships->filter(fn (ChildMember $membership): bool => $membership->isParent()), $nextStep, $instruments),
            'observerCards' => $this->cards($memberships->reject(fn (ChildMember $membership): bool => $membership->isParent()), $nextStep, $instruments),
            'currentChildId' => $user->activeMembership?->child_profile_id,
            'pendingInvitations' => ChildInvitation::query()
                ->with(['child', 'inviter'])
                ->where('email', mb_strtolower($user->email))
                ->where('status', InvitationStatus::Pending)
                ->where('expires_at', '>', now())
                ->whereNotIn('child_profile_id', $memberships->pluck('child_profile_id'))
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Build one card per child from that child's own records only.
     *
     * @param  Collection<int, ChildMember>  $memberships
     * @return Collection<int, array{membership: ChildMember, ageInMonths: int, instrument: string|null, latest: Assessment|null, nextStep: NextStepData|null}>
     */
    private function cards(Collection $memberships, NextStep $nextStep, ScreeningInstruments $instruments): Collection
    {
        return $memberships->values()->map(function (ChildMember $membership) use ($nextStep, $instruments): array {
            $child = $membership->child;
            $ageInMonths = $child->ageInMonths();
            $instrument = $instruments->activeForAge($ageInMonths);

            return [
                'membership' => $membership,
                'ageInMonths' => $ageInMonths,
                'instrument' => $instrument?->shortName(),
                // Observers never see screening results, so only a parent's card carries them.
                'latest' => $membership->isParent() && $instrument !== null ? $instruments->latestCompleted($child, $instrument->code) : null,
                'nextStep' => $membership->isParent()
                    ? $nextStep->for($child, $ageInMonths, $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->first())
                    : null,
            ];
        });
    }

    /**
     * Get the authenticated user.
     */
    private function user(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }
}
