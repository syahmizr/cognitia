<?php

namespace App\Livewire;

use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Members\RevokeMembership;
use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Services\History\DevelopmentalTimeline;
use App\Services\Notifications\NextStepNotices;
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

        if ($membership === null || $child === null) {
            return view('livewire.dashboard', [
                'membership' => null,
                'child' => null,
                'pendingInvitations' => ChildInvitation::query()
                    ->with(['child', 'inviter'])
                    ->where('email', mb_strtolower($user->email))
                    ->where('status', InvitationStatus::Pending)
                    ->where('expires_at', '>', now())
                    ->latest()
                    ->get(),
            ]);
        }

        $instrument = InstrumentVersion::active();
        $ageInMonths = $child->ageInMonths();

        $data = [
            'membership' => $membership,
            'child' => $child,
            'ageInMonths' => $ageInMonths,
            'instrument' => $instrument,
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
        ];

        return $membership->isParent()
            ? view('livewire.dashboard', [...$data, ...$this->parentData($child, $user, $instrument, $ageInMonths)])
            : view('livewire.dashboard', [...$data, ...$this->observerData($child, $user, $membership)]);
    }

    /**
     * Gather the parent's dashboard information.
     *
     * @return array<string, mixed>
     */
    private function parentData(ChildProfile $child, User $user, ?InstrumentVersion $instrument, int $ageInMonths): array
    {
        $notices = app(NextStepNotices::class);
        $completed = $child->assessments()->completed()->with('followupResult')->latest('completed_at')->get();
        $latest = $completed->first();
        $draft = $child->assessments()->inProgress()->withCount('responses')->first();
        $pendingInvitations = $child->invitations()->where('status', InvitationStatus::Pending)->where('expires_at', '>', now())->count();

        $observers = $child->activeMembers()->with('user')->where('role', '!=', ChildMemberRole::Parent)->get();

        return [
            'latestAssessment' => $latest,
            'draft' => $draft,
            'itemCount' => $instrument?->items()->count() ?? 20,
            'assessmentCount' => $completed->count(),
            'observationCount' => $child->observationReports()->count(),
            'observers' => $observers,
            'pendingInvitationCount' => $pendingInvitations,
            'recentObservations' => $child->observationReports()->latest('submitted_at')->limit(4)->get(),
            'timeline' => app(DevelopmentalTimeline::class)->for($child)->take(5),
            'eligibilityWindow' => $instrument?->eligibilityWindowFor($child),
            'scoreHistory' => $completed->reverse()->take(-6)->map(fn (Assessment $assessment): array => [
                'label' => $assessment->completed_at?->format('M Y') ?? '',
                'value' => (int) $assessment->total_score,
                'detail' => $assessment->risk_level?->label(),
            ])->values()->all(),
            'notifications' => $notices->forParent($child, $instrument, $ageInMonths, $latest, $draft, $pendingInvitations, $notices->newObservationCount($child, $user)),
        ];
    }

    /**
     * Gather the caregiver's or educator's dashboard information.
     *
     * @return array<string, mixed>
     */
    private function observerData(ChildProfile $child, User $user, ChildMember $membership): array
    {
        $ownReports = $child->observationReports()->where('observer_user_id', $user->id);
        $lastReport = (clone $ownReports)->latest('submitted_at')->first();

        return [
            'observationCount' => (clone $ownReports)->count(),
            'lastReport' => $lastReport,
            'recentObservations' => (clone $ownReports)->latest('submitted_at')->limit(5)->get(),
            'environmentHint' => $membership->role === ChildMemberRole::Educator
                ? __('As an educator, your observations from childcare or school show how :name behaves with other children and in group routines.', ['name' => $child->display_name])
                : __('As a caregiver, your observations from daily routines show how :name communicates, plays and responds at home or in care.', ['name' => $child->display_name]),
            'environmentsUsed' => (clone $ownReports)->distinct()->pluck('environment')->map(fn ($environment) => $environment->label())->all(),
            'notifications' => app(NextStepNotices::class)->forObserver($child, $lastReport),
        ];
    }
}
