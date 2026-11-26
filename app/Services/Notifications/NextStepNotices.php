<?php

namespace App\Services\Notifications;

use App\Enums\InvitationStatus;
use App\Enums\ScreeningOutcome;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\Screening\ScreeningInstruments;

/**
 * Builds the actionable "what to do next" notices shown on the dashboard and in the
 * header notification centre. Every notice is derived from the user's current records;
 * nothing is stored and nothing is invented.
 *
 * @phpstan-type Notice array{key: string, icon: string, tone: string, text: string, action: string|null, url: string|null}
 */
class NextStepNotices
{
    /**
     * Notices for any signed-in user. Administrators have none.
     *
     * @return array<int, Notice>
     */
    public function forUser(User $user): array
    {
        if ($user->isAdmin()) {
            return [];
        }

        $membership = $user->activeMembership?->loadMissing('child');
        $child = $membership?->child;

        if ($membership === null || $child === null) {
            return $this->forUnlinkedUser($user);
        }

        $received = $this->receivedInvitationNotice($user);

        if (! $membership->isParent()) {
            $lastReport = $child->observationReports()->where('observer_user_id', $user->id)->latest('submitted_at')->first();

            return [...$received, ...$this->forObserver($child, $lastReport)];
        }

        $draft = $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->first();
        $pendingInvitations = $child->invitations()->where('status', InvitationStatus::Pending)->where('expires_at', '>', now())->count();

        return [...$received, ...$this->forParent($child, $child->ageInMonths(), $draft, $pendingInvitations, $this->newObservationCount($child, $user))];
    }

    /**
     * A notice for an already-linked account that has been invited to another child.
     *
     * @return array<int, Notice>
     */
    private function receivedInvitationNotice(User $user): array
    {
        $invitations = ChildInvitation::query()
            ->where('email', mb_strtolower($user->email))
            ->where('status', InvitationStatus::Pending)
            ->where('expires_at', '>', now())
            ->whereNotIn('child_profile_id', $user->activeMemberships()->select('child_profile_id'))
            ->count();

        if ($invitations === 0) {
            return [];
        }

        return [['key' => 'invitation-received', 'icon' => 'envelope-open', 'tone' => 'teal', 'text' => trans_choice('You have :count invitation to observe another child.|You have :count invitations to observe another child.', $invitations), 'action' => __('Review'), 'url' => route('family.index')]];
    }

    /**
     * Observations submitted by other people in the last seven days.
     */
    public function newObservationCount(ChildProfile $child, User $parent): int
    {
        return $child->observationReports()
            ->where('observer_user_id', '!=', $parent->id)
            ->where('submitted_at', '>=', now()->subDays(7))
            ->count();
    }

    /**
     * Notices for a parent, in order of priority.
     *
     * @return array<int, Notice>
     */
    public function forParent(ChildProfile $child, int $ageInMonths, ?Assessment $draft, int $pendingInvitations, int $newObservations): array
    {
        $notifications = [];
        $instruments = app(ScreeningInstruments::class);
        $instrument = $instruments->activeForAge($ageInMonths);
        // Follow-Up, referral and rescreening notices come only from M-CHAT-R results.
        $latest = $instruments->latestCompleted($child, InstrumentVersion::MCHAT_R);
        $latestAq = $instruments->latestCompleted($child, InstrumentVersion::AQ_CHILD);
        $latestForInstrument = $instrument?->code === InstrumentVersion::AQ_CHILD ? $latestAq : $latest;

        foreach ($child->appointments()->scheduled()->whereBetween('scheduled_at', [now(), now()->addDays(7)])->oldest('scheduled_at')->get() as $appointment) {
            $notifications[] = ['key' => 'appointment-soon', 'icon' => 'calendar', 'tone' => 'teal', 'text' => __(':type :when (:date). See how to prepare.', ['type' => $appointment->type->label(), 'when' => $appointment->scheduled_at->diffForHumans(), 'date' => $appointment->scheduled_at->format('j M, g:i a')]), 'action' => __('Prepare'), 'url' => route('appointments.index')];
        }

        $overdue = $child->appointments()->scheduled()->where('scheduled_at', '<', now())->count();

        if ($overdue > 0) {
            $notifications[] = ['key' => 'appointment-overdue', 'icon' => 'exclamation-triangle', 'tone' => 'amber', 'text' => trans_choice(':count past appointment still needs its status updated.|:count past appointments still need their status updated.', $overdue), 'action' => __('Update'), 'url' => route('appointments.index')];
        }

        if ($latest !== null && $latest->finalOutcome()?->isReferral() && ! $child->appointments()->where('created_at', '>=', $latest->completed_at)->exists()) {
            $notifications[] = ['key' => 'evaluation-missing', 'icon' => 'calendar', 'tone' => 'rose', 'text' => __('No appointment has been recorded since the last screening recommended an evaluation.'), 'action' => __('Add appointment'), 'url' => route('appointments.index', ['type' => 'diagnostic_evaluation', 'assessment' => $latest->id])];
        }

        if ($instrument !== null && $draft === null && $latestForInstrument === null && $ageInMonths >= $instrument->max_age_months - 2) {
            $until = $instrument->eligibilityWindowFor($child)['until']->format('j M Y');

            $notifications[] = ['key' => 'window-closing', 'icon' => 'clock', 'tone' => 'amber', 'text' => $instrument->code === InstrumentVersion::AQ_CHILD
                ? __('The AQ-Child can only be used until :date. :name has not been screened with it yet.', ['date' => $until, 'name' => $child->display_name])
                : __('The M-CHAT-R can only be used until :date (:max months). :name has not been screened yet.', ['date' => $until, 'max' => $instrument->max_age_months, 'name' => $child->display_name]), 'action' => __('Start screening'), 'url' => route('screening.create')];
        }

        if ($draft !== null) {
            $notifications[] = ['key' => 'draft', 'icon' => 'pause-circle', 'tone' => 'amber', 'text' => __('You have an unfinished :instrument screening (:done answered). Your answers are saved.', ['instrument' => $draft->instrumentVersion->shortName(), 'done' => $draft->responses_count]), 'action' => __('Continue'), 'url' => route('screening.show', $draft)];
        }

        if ($latestAq?->reachedAqCutOff() && ! $child->appointments()->where('created_at', '>=', $latestAq->completed_at)->exists()) {
            $notifications[] = ['key' => 'aq-share', 'icon' => 'user-circle', 'tone' => 'rose', 'text' => __('The last AQ-Child result reached the cut-off. Please share it with a doctor; it is not a diagnosis.'), 'action' => __('View result'), 'url' => route('assessments.show', $latestAq)];
        }

        if ($latest?->awaitsFollowup()) {
            $notifications[] = ['key' => 'followup', 'icon' => 'clipboard-document-list', 'tone' => 'amber', 'text' => __('The last screening needs the M-CHAT-R/F Follow-Up interview with a professional. Record the results once it is done.'), 'action' => __('Record results'), 'url' => route('assessments.followup', $latest)];
        }

        if ($latest !== null && $latest->finalOutcome()?->isReferral()) {
            $notifications[] = ['key' => 'referral', 'icon' => 'user-circle', 'tone' => 'rose', 'text' => __('The last screening recommends a diagnostic evaluation with a qualified professional. See where to go and prepare the report.'), 'action' => __('View result'), 'url' => route('assessments.show', $latest)];
        }

        if ($latest?->outcome === ScreeningOutcome::RescreenAfter24Months && $draft === null) {
            $dueDate = $child->date_of_birth->copy()->addMonths(24);

            $notifications[] = $ageInMonths >= 24
                ? ['key' => 'rescreen', 'icon' => 'arrow-path', 'tone' => 'teal', 'text' => __(':name is now 24 months or older. The M-CHAT-R algorithm recommends screening again.', ['name' => $child->display_name]), 'action' => __('Screen again'), 'url' => route('screening.create')]
                : ['key' => 'rescreen-later', 'icon' => 'calendar', 'tone' => 'zinc', 'text' => __('A repeat screening is recommended after :name turns 24 months (:date).', ['name' => $child->display_name, 'date' => $dueDate->format('j M Y')]), 'action' => null, 'url' => null];
        }

        if ($draft === null && $instrument !== null && $latestForInstrument === null) {
            $notifications[] = ['key' => 'first-screening', 'icon' => 'clipboard-document-check', 'tone' => 'teal', 'text' => __(':name is in the :instrument age range. You can complete the first :instrument screening now.', ['name' => $child->display_name, 'instrument' => $instrument->shortName()]), 'action' => __('Start screening'), 'url' => route('screening.create')];
        } elseif ($draft === null && $instrument === null && $latest === null && $latestAq === null) {
            $notifications[] = ['key' => 'not-eligible', 'icon' => 'information-circle', 'tone' => 'zinc', 'text' => $instruments->unavailableMessage($child, $ageInMonths), 'action' => null, 'url' => null];
        }

        if ($newObservations > 0) {
            $notifications[] = ['key' => 'new-observations', 'icon' => 'document-text', 'tone' => 'teal', 'text' => trans_choice(':count new observation from your observers this week.|:count new observations from your observers this week.', $newObservations), 'action' => __('Review'), 'url' => route('observations.index')];
        }

        if ($pendingInvitations > 0) {
            $notifications[] = ['key' => 'invitations', 'icon' => 'envelope', 'tone' => 'zinc', 'text' => trans_choice(':count invitation is waiting to be accepted.|:count invitations are waiting to be accepted.', $pendingInvitations), 'action' => __('Manage'), 'url' => route('child.members')];
        }

        return $notifications;
    }

    /**
     * Notices for a caregiver, educator or other observer.
     *
     * @return array<int, Notice>
     */
    public function forObserver(ChildProfile $child, ?ObservationReport $lastReport): array
    {
        if ($lastReport === null) {
            return [['key' => 'first-observation', 'icon' => 'pencil-square', 'tone' => 'teal', 'text' => __('Record your first observation of :name.', ['name' => $child->display_name]), 'action' => __('New observation'), 'url' => route('observations.create')]];
        }

        if ($lastReport->submitted_at->lt(now()->subDays(30))) {
            return [['key' => 'observation-due', 'icon' => 'clock', 'tone' => 'zinc', 'text' => __('Your last observation was :time. A new observation helps the parent see changes over time.', ['time' => $lastReport->submitted_at->diffForHumans()]), 'action' => __('New observation'), 'url' => route('observations.create')]];
        }

        return [];
    }

    /**
     * Notices for an account that is not linked to a child yet.
     *
     * @return array<int, Notice>
     */
    private function forUnlinkedUser(User $user): array
    {
        $invitations = ChildInvitation::query()
            ->where('email', mb_strtolower($user->email))
            ->where('status', InvitationStatus::Pending)
            ->where('expires_at', '>', now())
            ->count();

        if ($invitations > 0) {
            return [['key' => 'invitation-received', 'icon' => 'envelope-open', 'tone' => 'teal', 'text' => trans_choice('You have :count invitation to observe a child.|You have :count invitations to observe a child.', $invitations), 'action' => __('Review'), 'url' => route('dashboard')]];
        }

        return [['key' => 'not-linked', 'icon' => 'user-plus', 'tone' => 'zinc', 'text' => __('Your account is not linked to a child yet. Create your child\'s profile, or ask a parent to invite you.'), 'action' => __('Get started'), 'url' => route('dashboard')]];
    }
}
