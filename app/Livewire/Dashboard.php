<?php

namespace App\Livewire;

use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Members\RevokeMembership;
use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Enums\ScreeningOutcome;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\User;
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
        $completed = $child->assessments()->completed()->with('followupResult')->latest('completed_at')->get();
        $latest = $completed->first();
        $draft = $child->assessments()->inProgress()->withCount('responses')->first();
        $pendingInvitations = $child->invitations()->where('status', InvitationStatus::Pending)->where('expires_at', '>', now())->get();
        $newObservations = $child->observationReports()
            ->where('observer_user_id', '!=', $user->id)
            ->where('submitted_at', '>=', now()->subDays(7))
            ->count();

        $observers = $child->activeMembers()->with('user')->where('role', '!=', ChildMemberRole::Parent)->get();

        return [
            'latestAssessment' => $latest,
            'draft' => $draft,
            'itemCount' => $instrument?->items()->count() ?? 20,
            'assessmentCount' => $completed->count(),
            'observationCount' => $child->observationReports()->count(),
            'observers' => $observers,
            'pendingInvitationCount' => $pendingInvitations->count(),
            'recentObservations' => $child->observationReports()->latest('submitted_at')->limit(5)->get(),
            'scoreHistory' => $completed->reverse()->take(-6)->map(fn (Assessment $assessment): array => [
                'label' => $assessment->completed_at?->format('M Y') ?? '',
                'value' => (int) $assessment->total_score,
                'detail' => $assessment->risk_level?->label(),
            ])->values()->all(),
            'notifications' => $this->parentNotifications($child, $instrument, $ageInMonths, $latest, $draft, $pendingInvitations->count(), $newObservations),
        ];
    }

    /**
     * Build the parent's actionable notifications from the current data.
     *
     * @return array<int, array{icon: string, tone: string, text: string, action: string|null, url: string|null}>
     */
    private function parentNotifications(ChildProfile $child, ?InstrumentVersion $instrument, int $ageInMonths, ?Assessment $latest, ?Assessment $draft, int $pendingInvitations, int $newObservations): array
    {
        $notifications = [];

        foreach ($child->appointments()->scheduled()->whereBetween('scheduled_at', [now(), now()->addDays(7)])->oldest('scheduled_at')->get() as $appointment) {
            $notifications[] = ['icon' => 'calendar', 'tone' => 'teal', 'text' => __(':type :when (:date). See how to prepare.', ['type' => $appointment->type->label(), 'when' => $appointment->scheduled_at->diffForHumans(), 'date' => $appointment->scheduled_at->format('j M, g:i a')]), 'action' => __('Prepare'), 'url' => route('appointments.index')];
        }

        $overdue = $child->appointments()->scheduled()->where('scheduled_at', '<', now())->count();

        if ($overdue > 0) {
            $notifications[] = ['icon' => 'exclamation-triangle', 'tone' => 'amber', 'text' => trans_choice(':count past appointment still needs its status updated.|:count past appointments still need their status updated.', $overdue), 'action' => __('Update'), 'url' => route('appointments.index')];
        }

        if ($latest !== null && $latest->finalOutcome()?->isReferral() && ! $child->appointments()->where('created_at', '>=', $latest->completed_at)->exists()) {
            $notifications[] = ['icon' => 'calendar', 'tone' => 'rose', 'text' => __('No appointment has been recorded since the last screening recommended an evaluation.'), 'action' => __('Add appointment'), 'url' => route('appointments.index', ['type' => 'diagnostic_evaluation', 'assessment' => $latest->id])];
        }

        if ($instrument !== null && $draft === null && $instrument->acceptsAge($ageInMonths) && $ageInMonths >= $instrument->max_age_months - 2) {
            $screenedInWindow = $child->assessments()->completed()->where('child_age_months', '>=', $instrument->min_age_months)->exists();

            if (! $screenedInWindow) {
                $notifications[] = ['icon' => 'clock', 'tone' => 'amber', 'text' => __('The M-CHAT-R can only be used until :date (:max months). :name has not been screened yet.', ['date' => $instrument->eligibilityWindowFor($child)['until']->format('j M Y'), 'max' => $instrument->max_age_months, 'name' => $child->display_name]), 'action' => __('Start screening'), 'url' => route('screening.create')];
            }
        }

        if ($draft !== null) {
            $notifications[] = ['icon' => 'pause-circle', 'tone' => 'amber', 'text' => __('You have an unfinished screening (:done answered). Your answers are saved.', ['done' => $draft->responses_count]), 'action' => __('Continue'), 'url' => route('screening.show', $draft)];
        }

        if ($latest?->awaitsFollowup()) {
            $notifications[] = ['icon' => 'clipboard-document-list', 'tone' => 'amber', 'text' => __('The last screening needs the M-CHAT-R/F Follow-Up interview with a professional. Record the results once it is done.'), 'action' => __('Record results'), 'url' => route('assessments.followup', $latest)];
        }

        if ($latest !== null && $latest->finalOutcome()?->isReferral()) {
            $notifications[] = ['icon' => 'user-circle', 'tone' => 'rose', 'text' => __('The last screening recommends a diagnostic evaluation with a qualified professional. See where to go and prepare the report.'), 'action' => __('View result'), 'url' => route('assessments.show', $latest)];
        }

        if ($latest?->outcome === ScreeningOutcome::RescreenAfter24Months && $draft === null) {
            $dueDate = $child->date_of_birth->copy()->addMonths(24);

            $notifications[] = $ageInMonths >= 24
                ? ['icon' => 'arrow-path', 'tone' => 'teal', 'text' => __(':name is now 24 months or older. The M-CHAT-R algorithm recommends screening again.', ['name' => $child->display_name]), 'action' => __('Screen again'), 'url' => route('screening.create')]
                : ['icon' => 'calendar', 'tone' => 'zinc', 'text' => __('A repeat screening is recommended after :name turns 24 months (:date).', ['name' => $child->display_name, 'date' => $dueDate->format('j M Y')]), 'action' => null, 'url' => null];
        }

        if ($latest === null && $draft === null && $instrument !== null) {
            $notifications[] = $instrument->acceptsAge($ageInMonths)
                ? ['icon' => 'clipboard-document-check', 'tone' => 'teal', 'text' => __(':name is in the M-CHAT-R age range. You can complete the first screening now.', ['name' => $child->display_name]), 'action' => __('Start screening'), 'url' => route('screening.create')]
                : ['icon' => 'information-circle', 'tone' => 'zinc', 'text' => __('The M-CHAT-R is for children aged :min–:max months; :name is :age months old. You can still record observations.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]), 'action' => null, 'url' => null];
        }

        if ($newObservations > 0) {
            $notifications[] = ['icon' => 'document-text', 'tone' => 'teal', 'text' => trans_choice(':count new observation from your observers this week.|:count new observations from your observers this week.', $newObservations), 'action' => __('Review'), 'url' => route('observations.index')];
        }

        if ($pendingInvitations > 0) {
            $notifications[] = ['icon' => 'envelope', 'tone' => 'zinc', 'text' => trans_choice(':count invitation is waiting to be accepted.|:count invitations are waiting to be accepted.', $pendingInvitations), 'action' => __('Manage'), 'url' => route('child.members')];
        }

        return $notifications;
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

        $notifications = [];

        if ($lastReport === null) {
            $notifications[] = ['icon' => 'pencil-square', 'tone' => 'teal', 'text' => __('Record your first observation of :name.', ['name' => $child->display_name]), 'action' => __('New observation'), 'url' => route('observations.create')];
        } elseif ($lastReport->submitted_at->lt(now()->subDays(30))) {
            $notifications[] = ['icon' => 'clock', 'tone' => 'zinc', 'text' => __('Your last observation was :time. A new observation helps the parent see changes over time.', ['time' => $lastReport->submitted_at->diffForHumans()]), 'action' => __('New observation'), 'url' => route('observations.create')];
        }

        return [
            'observationCount' => (clone $ownReports)->count(),
            'lastReport' => $lastReport,
            'recentObservations' => (clone $ownReports)->latest('submitted_at')->limit(5)->get(),
            'environmentHint' => $membership->role === ChildMemberRole::Educator
                ? __('As an educator, your observations from childcare or school show how :name behaves with other children and in group routines.', ['name' => $child->display_name])
                : __('As a caregiver, your observations from daily routines show how :name communicates, plays and responds at home or in care.', ['name' => $child->display_name]),
            'notifications' => $notifications,
        ];
    }
}
