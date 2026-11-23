<?php

namespace App\Livewire\Admin;

use App\Enums\AssessmentStatus;
use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Enums\MembershipStatus;
use App\Enums\RiskLevel;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationReport;
use App\Models\RuleSet;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Shows anonymous, aggregate statistics only. No identifiable child data is loaded.
 */
#[Title('Administration')]
class AdminDashboard extends Component
{
    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        $membersByRole = ChildMember::query()
            ->where('status', MembershipStatus::Active)
            ->selectRaw('role, count(*) as aggregate')
            ->groupBy('role')
            ->pluck('aggregate', 'role');

        $assessmentsByRisk = Assessment::query()
            ->where('status', AssessmentStatus::Completed)
            ->selectRaw('risk_level, count(*) as aggregate')
            ->groupBy('risk_level')
            ->pluck('aggregate', 'risk_level');

        $invitationsByStatus = ChildInvitation::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $since = now()->startOfMonth()->subMonths(5);
        $completedDates = Assessment::query()
            ->where('status', AssessmentStatus::Completed)
            ->where('completed_at', '>=', $since)
            ->pluck('completed_at');

        $monthly = collect(range(5, 0))->map(function (int $monthsAgo) use ($completedDates): array {
            $month = now()->startOfMonth()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'value' => $completedDates->filter(fn ($date) => $date !== null && $month->isSameMonth($date))->count(),
                'detail' => $month->format('F Y'),
            ];
        })->all();

        return view('livewire.admin.admin-dashboard', [
            'monthlyScreenings' => $monthly,
            'userCount' => User::count(),
            'recentActivity' => AuditLog::query()->with('actor')->latest('created_at')->latest('id')->limit(8)->get(),
            'childCount' => ChildProfile::count(),
            'observationCount' => ObservationReport::count(),
            'assessmentCount' => Assessment::query()->where('status', AssessmentStatus::Completed)->count(),
            'membersByRole' => collect(ChildMemberRole::cases())->mapWithKeys(fn (ChildMemberRole $role) => [$role->label() => (int) ($membersByRole[$role->value] ?? 0)]),
            'assessmentsByRisk' => collect(RiskLevel::cases())->map(fn (RiskLevel $level) => ['level' => $level, 'count' => (int) ($assessmentsByRisk[$level->value] ?? 0)]),
            'invitationsByStatus' => collect(InvitationStatus::cases())->mapWithKeys(fn (InvitationStatus $status) => [$status->label() => (int) ($invitationsByStatus[$status->value] ?? 0)]),
            'activeInstrument' => InstrumentVersion::active(),
            'activeRuleSet' => RuleSet::active(),
            'suspendedCount' => User::query()->whereNotNull('suspended_at')->count(),
            'configuration' => [
                __('Environment') => app()->environment(),
                __('Time zone') => config('app.timezone'),
                __('Mail delivery') => config('mail.default'),
                __('Queue') => config('queue.default'),
                __('Appointment reminders') => __('Daily at 08:00'),
            ],
        ]);
    }
}
