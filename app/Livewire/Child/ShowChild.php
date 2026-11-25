<?php

namespace App\Livewire\Child;

use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\AuditLog;
use App\Models\ChildMember;
use App\Models\InstrumentVersion;
use App\Services\History\DevelopmentalTimeline;
use App\Services\Screening\ScreeningInstruments;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The parent's overview of the child: profile, screenings, observers and activity.
 */
#[Title('Child profile')]
class ShowChild extends Component
{
    use ResolvesLinkedChild;

    /**
     * Only the parent may view the full profile.
     */
    public function mount(): void
    {
        $this->authorize('viewFull', $this->linkedChild());
    }

    /**
     * Render the component.
     */
    public function render(DevelopmentalTimeline $timeline): View
    {
        $child = $this->linkedChild();
        $ageInMonths = $child->ageInMonths();
        // The instrument that fits the child's age; otherwise the M-CHAT-R, to show its window.
        $instrument = app(ScreeningInstruments::class)->activeForAge($ageInMonths) ?? InstrumentVersion::active();

        $observers = $child->activeMembers()->with('user')->where('role', '!=', ChildMemberRole::Parent)->get();
        $lastActivity = $child->observationReports()
            ->selectRaw('observer_user_id, max(submitted_at) as last_submitted_at, count(*) as reports')
            ->groupBy('observer_user_id')
            ->get()
            ->keyBy('observer_user_id');

        return view('livewire.child.show-child', [
            'child' => $child,
            'ageInMonths' => $ageInMonths,
            'ageLabel' => $this->ageLabel($ageInMonths),
            'instrument' => $instrument,
            'isEligible' => $instrument?->acceptsAge($ageInMonths) ?? false,
            'window' => $instrument?->eligibilityWindowFor($child),
            'assessments' => $child->assessments()->completed()->with(['followupResult', 'instrumentVersion'])->latest('completed_at')->limit(5)->get(),
            'assessmentCount' => $child->assessments()->completed()->count(),
            'draft' => $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->first(),
            'observers' => $observers->map(fn (ChildMember $member): array => [
                'member' => $member,
                'reports' => (int) ($lastActivity->get($member->user_id)?->getAttribute('reports') ?? 0),
                'lastSubmittedAt' => $lastActivity->get($member->user_id)?->getAttribute('last_submitted_at'),
            ]),
            'pendingInvitations' => $child->invitations()->where('status', InvitationStatus::Pending)->where('expires_at', '>', now())->count(),
            'observationsByRole' => $child->observationReports()->selectRaw('observer_role, count(*) as total')->groupBy('observer_role')->pluck('total', 'observer_role'),
            'observationCount' => $child->observationReports()->count(),
            'nextAppointment' => $child->appointments()->scheduled()->where('scheduled_at', '>=', now())->oldest('scheduled_at')->first(),
            'timeline' => $timeline->for($child)->take(6),
            'activity' => $this->groupRepeats(AuditLog::query()
                ->with('actor')
                ->where('child_profile_id', $child->id)
                ->whereIn('action', array_keys($this->activityLabels()))
                ->latest('id')
                ->limit(30)
                ->get())->take(6),
            'activityLabels' => $this->activityLabels(),
        ]);
    }

    /**
     * Collapse consecutive entries with the same action and actor into one, with a count.
     *
     * @param  EloquentCollection<int, AuditLog>  $logs
     * @return Collection<int, array{log: AuditLog, count: int}>
     */
    private function groupRepeats(EloquentCollection $logs): Collection
    {
        /** @var array<int, array{log: AuditLog, count: int}> $groups */
        $groups = [];

        foreach ($logs as $log) {
            $last = array_key_last($groups);

            if ($last !== null && $groups[$last]['log']->action === $log->action && $groups[$last]['log']->actor_user_id === $log->actor_user_id) {
                $groups[$last]['count']++;

                continue;
            }

            $groups[] = ['log' => $log, 'count' => 1];
        }

        return collect($groups);
    }

    /**
     * A readable age, for example "1 year 10 months".
     */
    private function ageLabel(int $months): string
    {
        $years = intdiv($months, 12);
        $remainder = $months % 12;

        if ($years === 0) {
            return trans_choice(':count month|:count months', $remainder);
        }

        return trim(trans_choice(':count year|:count years', $years).' '.($remainder > 0 ? trans_choice(':count month|:count months', $remainder) : ''));
    }

    /**
     * Audit actions shown as recent activity, with their label and icon.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    private function activityLabels(): array
    {
        return [
            'child.created' => [__('Child profile created'), 'user-plus'],
            'child.updated' => [__('Child profile updated'), 'pencil-square'],
            'invitation.created' => [__('Observer invited'), 'envelope'],
            'invitation.revoked' => [__('Invitation cancelled'), 'x-mark'],
            'invitation.accepted' => [__('Invitation accepted'), 'check'],
            'invitation.rejected' => [__('Invitation declined'), 'x-mark'],
            'assessment.started' => [__('Screening started'), 'play'],
            'assessment.completed' => [__('Screening completed'), 'clipboard-document-check'],
            'assessment.discarded' => [__('Unfinished screening discarded'), 'trash'],
            'followup.recorded' => [__('Follow-Up results recorded'), 'clipboard-document-list'],
            'appointment.created' => [__('Appointment added'), 'calendar'],
            'appointment.updated' => [__('Appointment updated'), 'calendar'],
            'appointment.status_changed' => [__('Appointment status updated'), 'calendar'],
            'appointment.deleted' => [__('Appointment removed'), 'calendar'],
            'report.downloaded' => [__('PDF report downloaded'), 'document-arrow-down'],
        ];
    }
}
