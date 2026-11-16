<?php

namespace App\Services\Reports;

use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\Screening\FollowupTracker;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Collects the data for the consolidated report a parent can give to a professional.
 * Every record keeps its source: official M-CHAT-R results (parent report), Follow-Up
 * results (professional interview), observations (named observer and role) and
 * appointments (recorded by the parent).
 */
class ChildReportBuilder
{
    /**
     * Observation periods the parent can choose, in days (null = all records).
     * PHP stores the numeric keys as integers.
     *
     * @var array<int|string, int|null>
     */
    public const PERIODS = ['90' => 90, '180' => 180, '365' => 365, 'all' => null];

    public function __construct(private FollowupTracker $tracker) {}

    /**
     * Build the report data.
     *
     * @return array{child: ChildProfile, ageInMonths: int, generatedAt: CarbonInterface, generatedBy: User, since: CarbonInterface|null, assessments: Collection<int, Assessment>, followupStatuses: array<int, array{label: string, tone: string, description: string}>, includeAnswers: bool, appointments: Collection<int, Appointment>, observations: Collection<int, ObservationReport>, includeObservations: bool, instrument: InstrumentVersion|null}
     */
    public function build(ChildProfile $child, User $parent, string $period = 'all', bool $includeAnswers = true, bool $includeObservations = true): array
    {
        $days = array_key_exists($period, self::PERIODS) ? self::PERIODS[$period] : null;
        $since = $days === null ? null : now()->subDays($days)->startOfDay();

        $assessments = $child->assessments()
            ->completed()
            ->with(['completedBy', 'responses.checklistItem', 'followupResult.itemResults.checklistItem'])
            ->latest('completed_at')
            ->get();

        $observations = $includeObservations
            ? $child->observationReports()
                ->with('responses')
                ->when($since, fn ($query) => $query->where('observed_on', '>=', $since->toDateString()))
                ->latest('observed_on')
                ->get()
            : collect();

        return [
            'child' => $child,
            'ageInMonths' => $child->ageInMonths(),
            'generatedAt' => now(),
            'generatedBy' => $parent,
            'since' => $since,
            'assessments' => $assessments,
            'followupStatuses' => $assessments->mapWithKeys(fn (Assessment $assessment) => [
                $assessment->id => array_intersect_key($this->tracker->statusFor($assessment), array_flip(['label', 'tone', 'description'])),
            ])->all(),
            'includeAnswers' => $includeAnswers,
            'appointments' => $child->appointments()->latest('scheduled_at')->get(),
            'observations' => $observations,
            'includeObservations' => $includeObservations,
            'instrument' => $assessments->first()->instrumentVersion ?? InstrumentVersion::active(),
        ];
    }
}
