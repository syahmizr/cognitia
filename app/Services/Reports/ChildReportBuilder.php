<?php

namespace App\Services\Reports;

use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\Screening\FollowupTracker;
use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Barryvdh\DomPDF\PDF;
use Carbon\CarbonInterface;
use Dompdf\Canvas;
use Dompdf\FontMetrics;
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
     * @return array{reference: string, periodLabel: string, relationship: string, child: ChildProfile, ageInMonths: int, generatedAt: CarbonInterface, generatedBy: User, since: CarbonInterface|null, assessments: Collection<int, Assessment>, followupStatuses: array<int, array{label: string, tone: string, description: string}>, includeAnswers: bool, appointments: Collection<int, Appointment>, observations: Collection<int, ObservationReport>, includeObservations: bool, instrument: InstrumentVersion|null, instrumentsUsed: Collection<int, InstrumentVersion>, hasAqChild: bool, hasMchat: bool}
     */
    public function build(ChildProfile $child, User $parent, string $period = 'all', bool $includeAnswers = true, bool $includeObservations = true): array
    {
        $days = array_key_exists($period, self::PERIODS) ? self::PERIODS[$period] : null;
        $since = $days === null ? null : now()->subDays($days)->startOfDay();

        $assessments = $child->assessments()
            ->completed()
            ->with(['completedBy', 'instrumentVersion', 'responses.checklistItem', 'followupResult.itemResults.checklistItem'])
            ->latest('completed_at')
            ->get();

        $observations = $includeObservations
            ? $child->observationReports()
                ->with('responses')
                ->when($since, fn ($query) => $query->where('observed_on', '>=', $since->toDateString()))
                ->latest('observed_on')
                ->get()
            : collect();

        $generatedAt = now();

        return [
            'reference' => sprintf('COG-%05d-%s', $child->id, $generatedAt->format('Ymd-Hi')),
            'periodLabel' => $days === null ? __('All records') : __('Last :days days (from :date)', ['days' => $days, 'date' => $since?->format('j M Y')]),
            'relationship' => $parent->membershipFor($child)?->relationship_label ?: __('Parent'),
            'child' => $child,
            'ageInMonths' => $child->ageInMonths(),
            'generatedAt' => $generatedAt,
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
            // Every instrument version used, so the report names each one and its own notes.
            'instrumentsUsed' => $assessments->pluck('instrumentVersion')->unique('id')->values(),
            'hasAqChild' => $assessments->contains(fn (Assessment $assessment): bool => $assessment->isAqChild()),
            'hasMchat' => $assessments->contains(fn (Assessment $assessment): bool => ! $assessment->isAqChild()),
        ];
    }

    /**
     * Render the report data as an A4 PDF with "Page X of Y" in the footer of every page.
     * The page total is stamped after layout because dompdf does not support counter(pages).
     *
     * @param  array<string, mixed>  $data
     */
    public function pdf(array $data): PDF
    {
        $pdf = PdfFacade::loadView('reports.child-summary', $data)->setPaper('a4');
        $pdf->render();

        $pdf->getDomPDF()->getCanvas()->page_script(function (int $pageNumber, int $pageCount, Canvas $canvas, FontMetrics $fontMetrics): void {
            $text = __('Page :page of :pages', ['page' => $pageNumber, 'pages' => $pageCount]);
            $font = $fontMetrics->getFont('DejaVu Serif');
            $size = 6.8;
            $rightEdge = $canvas->get_width() - self::mm(18);

            $canvas->text($rightEdge - $fontMetrics->getTextWidth($text, $font, $size), $canvas->get_height() - self::mm(17.5), $text, $font, $size, [0, 0, 0]);
        });

        return $pdf;
    }

    private static function mm(float $millimetres): float
    {
        return $millimetres * 72 / 25.4;
    }
}
