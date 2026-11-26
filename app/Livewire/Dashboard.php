<?php

namespace App\Livewire;

use App\Actions\Children\SwitchChild;
use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Members\RevokeMembership;
use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\History\DevelopmentalTimeline;
use App\Services\Home\NextStep;
use App\Services\Notifications\NextStepNotices;
use App\Services\Screening\ScreeningInstruments;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;

    public bool $acknowledged = false;

    /**
     * An account with several children starts at the family overview until one child is chosen.
     */
    public function mount(): void
    {
        if (! session(User::CHILD_CHOSEN_SESSION_KEY) && $this->user()->activeMemberships()->count() > 1) {
            $this->redirectRoute('family.index', navigate: true);
        }
    }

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

        $membership = $acceptInvitation->handle($this->user(), $invitation);
        app(SwitchChild::class)->handle($this->user(), $membership->child);

        $this->celebrate(__('You\'re in! Thank you for helping this family.'), redirecting: true);

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Let an external observer end their own access to the child.
     */
    public function leaveChild(RevokeMembership $revokeMembership): void
    {
        $membership = $this->linkedMembership();

        abort_if($membership->isParent(), 403);

        $revokeMembership->handle($membership, $this->user());

        // Any other children the account still has are offered again from the start.
        session()->forget([User::CURRENT_CHILD_SESSION_KEY, User::CHILD_CHOSEN_SESSION_KEY]);

        Flux::toast(text: __('You no longer have access to this child.'));

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Render the role-aware dashboard.
     */
    public function render(): View
    {
        $user = $this->user();
        $membership = $this->linkedChildId === null && $user->activeMembership === null
            ? null
            : $this->linkedMembership()->load('child');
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

        $ageInMonths = $child->ageInMonths();
        $instrument = app(ScreeningInstruments::class)->activeForAge($ageInMonths);

        $data = [
            'membership' => $membership,
            'child' => $child,
            'ageInMonths' => $ageInMonths,
            'instrument' => $instrument,
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
        ];

        return $membership->isParent()
            ? view('livewire.dashboard', [...$data, ...$this->parentData($child, $user, $ageInMonths)])
            : view('livewire.dashboard', [...$data, ...$this->observerData($child, $user, $membership)]);
    }

    /**
     * Gather the parent's home page: one next step, the latest three moments of the child's
     * journey and the other tasks that are genuinely waiting.
     *
     * @return array<string, mixed>
     */
    private function parentData(ChildProfile $child, User $user, int $ageInMonths): array
    {
        $notices = app(NextStepNotices::class);
        $latest = $child->assessments()->completed()->with(['followupResult', 'instrumentVersion'])->latest('completed_at')->first();
        $draft = $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->first();
        $pendingInvitations = $child->invitations()->where('status', InvitationStatus::Pending)->where('expires_at', '>', now())->count();

        $nextStep = app(NextStep::class)->for($child, $ageInMonths, $draft);

        $waiting = collect($notices->forParent($child, $ageInMonths, $draft, $pendingInvitations, $notices->newObservationCount($child, $user)))
            ->reject(fn (array $notice): bool => in_array($notice['key'], $nextStep['replaces'], true))
            ->values()
            ->all();

        return [
            'nextStep' => $nextStep,
            // Shown only beside an unfinished screening, clearly as the earlier result.
            'previousAssessment' => $draft !== null ? $latest : null,
            // Screenings, Follow-Up results, observations and appointments; the profile entry stays on the full timeline.
            'journey' => app(DevelopmentalTimeline::class)->for($child)->reject(fn (array $entry): bool => $entry['kind'] === 'profile')->take(3)->values(),
            'notifications' => $waiting,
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
            'recentObservations' => (clone $ownReports)->latest('submitted_at')->limit(5)->get(),
            'ownCount' => (clone $ownReports)->count(),
            'lastReport' => $lastReport,
            'ownEnvironments' => (clone $ownReports)->get(['environment'])->map(fn (ObservationReport $report): string => $report->environment->value)->unique()->values()->all(),
            'isEducator' => $membership->role === ChildMemberRole::Educator,
            'environmentHint' => $membership->role === ChildMemberRole::Educator
                ? __('As an educator, your observations from childcare or school show how :name behaves with other children and in group routines.', ['name' => $child->display_name])
                : __('As a caregiver, your observations from daily routines show how :name communicates, plays and responds at home or in care.', ['name' => $child->display_name]),
            'notifications' => app(NextStepNotices::class)->forObserver($child, $lastReport),
        ];
    }
}
