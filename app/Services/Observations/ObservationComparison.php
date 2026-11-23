<?php

namespace App\Services\Observations;

use App\Enums\ObservationEnvironment;
use App\Models\ChildProfile;
use App\Models\ObservationPrompt;
use App\Models\ObservationReport;
use App\Models\ObservationResponse;
use Illuminate\Support\Collection;

/**
 * Lays observations side by side by observation area and environment.
 *
 * It only reports which environments and observers described each area; it does not
 * interpret, score or combine the observations, and it is never linked to M-CHAT-R
 * scoring. "Similar" means the same area was described in more than one environment;
 * "different" means it was described in only one.
 */
class ObservationComparison
{
    /**
     * Build the comparison for observations made on or after the given date.
     *
     * @return array{areas: array<int, array{area: string, cells: array<string, Collection<int, array{report: ObservationReport, text: string}>>, environments: array<int, string>, pattern: string}>, environments: array<int, ObservationEnvironment>, reportCounts: array<string, int>, observers: Collection<int, array{name: string, role: string, role_value: string, count: int}>, total: int}
     */
    public function for(ChildProfile $child, ?string $since = null): array
    {
        $reports = $child->observationReports()
            ->with('responses')
            ->when($since, fn ($query) => $query->where('observed_on', '>=', $since))
            ->latest('observed_on')
            ->get();

        $environments = ObservationEnvironment::cases();
        /** @var array<string, int> $areaPosition */
        $areaPosition = ObservationPrompt::query()->orderBy('sort_order')->orderBy('id')->pluck('area')->flip()->all();

        $cellsByArea = [];

        foreach ($reports as $report) {
            foreach ($report->responses as $response) {
                $cellsByArea[$response->area_snapshot][$report->environment->value][] = ['report' => $report, 'text' => $response->response];
            }

            if ($report->content) {
                $cellsByArea[__('General notes')][$report->environment->value][] = ['report' => $report, 'text' => $report->content];
            }
        }

        $areas = collect($cellsByArea)
            ->map(function (array $byEnvironment, string $area) use ($environments): array {
                $cells = [];

                foreach ($environments as $environment) {
                    $cells[$environment->value] = collect($byEnvironment[$environment->value] ?? []);
                }

                $covered = array_keys(array_filter($cells, fn (Collection $entries) => $entries->isNotEmpty()));

                return [
                    'area' => $area,
                    'cells' => $cells,
                    'environments' => $covered,
                    'pattern' => count($covered) > 1 ? 'similar' : 'different',
                ];
            })
            ->sortBy(fn (array $row): int => $areaPosition[$row['area']] ?? PHP_INT_MAX)
            ->values()
            ->all();

        return [
            'areas' => $areas,
            'environments' => $environments,
            'reportCounts' => collect($environments)->mapWithKeys(fn (ObservationEnvironment $environment) => [
                $environment->value => $reports->where('environment', $environment)->count(),
            ])->all(),
            'observers' => $reports->groupBy('observer_name')->map(fn (Collection $group, string $name) => [
                'name' => $name,
                'role' => $group->first()->observer_role->label(),
                'role_value' => $group->first()->observer_role->value,
                'count' => $group->count(),
            ])->values(),
            'total' => $reports->count(),
        ];
    }

    /**
     * Shorten a response for display in a comparison cell.
     */
    public static function excerpt(ObservationResponse|string $text, int $limit = 220): string
    {
        $value = $text instanceof ObservationResponse ? $text->response : $text;

        return mb_strlen($value) > $limit ? mb_substr($value, 0, $limit).'…' : $value;
    }
}
