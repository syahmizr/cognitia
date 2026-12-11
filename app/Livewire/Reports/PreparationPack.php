<?php

namespace App\Livewire\Reports;

use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\Appointment;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use App\Services\History\DevelopmentalTimeline;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * "Prepare for your appointment": the parent chooses exactly which records, questions and
 * notes to take to a professional, previews them, and downloads a PDF. Nothing is sent to
 * anyone, and only records of this child that the parent may see can be chosen.
 */
#[Title('Prepare for your appointment')]
class PreparationPack extends Component
{
    use ResolvesLinkedChild;

    /**
     * The appointment being prepared for, when the parent came from one.
     */
    #[Locked]
    public ?int $appointmentId = null;

    public bool $includeProfile = true;

    public bool $includeHistory = false;

    /** @var list<int> */
    public array $assessmentIds = [];

    /** @var list<int> */
    public array $observationIds = [];

    /** @var list<int> */
    public array $appointmentIds = [];

    public string $questions = '';

    public string $notes = '';

    /**
     * Only the parent prepares the pack. The latest screening is chosen to start with.
     */
    public function mount(): void
    {
        $child = $this->linkedChild();
        $this->authorize('viewFull', $child);

        $appointment = $child->appointments()->find(request()->integer('appointment'));
        $this->appointmentId = $appointment?->id;

        if ($appointment?->notes) {
            $this->questions = $appointment->notes;
        }

        $latest = $child->assessments()->completed()->latest('completed_at')->value('id');
        $this->assessmentIds = $latest !== null ? [(int) $latest] : [];
    }

    /**
     * Download the pack as a PDF.
     */
    public function download(): StreamedResponse
    {
        $child = $this->linkedChild();
        $this->authorize('viewFull', $child);

        $this->validate([
            'questions' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'assessmentIds.*' => ['integer'],
            'observationIds.*' => ['integer'],
            'appointmentIds.*' => ['integer'],
        ]);

        $data = $this->packData();
        $pdf = Pdf::loadView('reports.preparation-pack', $data)->setPaper('a4');

        AuditLog::record('preparation_pack.downloaded', $child, $child->id, [
            'screenings' => $data['assessments']->count(),
            'observations' => $data['observations']->count(),
            'appointments' => $data['appointments']->count(),
            'history' => $this->includeHistory,
        ], $this->user());

        $filename = sprintf('cognitia-appointment-preparation-%s-%s.pdf', Str::slug($child->display_name) ?: 'child', now()->format('Y-m-d'));

        return response()->streamDownload(fn () => print ($pdf->output()), $filename, ['Content-Type' => 'application/pdf']);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $child = $this->linkedChild();

        return view('livewire.reports.preparation-pack', [
            'child' => $child,
            'allAssessments' => $child->assessments()->completed()->with('instrumentVersion')->latest('completed_at')->get(),
            'allObservations' => $child->observationReports()->latest('observed_on')->get()->filter(fn (ObservationReport $report): bool => $this->user()->can('view', $report))->values(),
            'allAppointments' => $child->appointments()->where('scheduled_at', '<', now())->latest('scheduled_at')->get(),
            'appointment' => $this->appointmentId !== null ? $child->appointments()->find($this->appointmentId) : null,
            'preview' => $this->packData(),
        ]);
    }

    /**
     * Everything the pack contains, limited to this child and to records the parent may see.
     *
     * @return array{child: ChildProfile, ageInMonths: int, includeProfile: bool, assessments: Collection<int, Assessment>, observations: Collection<int, ObservationReport>, appointments: Collection<int, Appointment>, appointment: Appointment|null, history: Collection<int, array<string, mixed>>, questions: list<string>, notes: string, generatedAt: CarbonInterface, generatedBy: string}
     */
    private function packData(): array
    {
        $child = $this->linkedChild();
        $ids = fn (array $values): array => array_values(array_unique(array_map('intval', $values)));

        return [
            'child' => $child,
            'ageInMonths' => $child->ageInMonths(),
            'includeProfile' => $this->includeProfile,
            'assessments' => $child->assessments()->completed()->with('instrumentVersion')->whereIn('id', $ids($this->assessmentIds))->latest('completed_at')->get(),
            'observations' => $child->observationReports()->with('responses')->whereIn('id', $ids($this->observationIds))->latest('observed_on')->get()
                ->filter(fn (ObservationReport $report): bool => $this->user()->can('view', $report))->values(),
            'appointments' => $child->appointments()->whereIn('id', $ids($this->appointmentIds))->where('scheduled_at', '<', now())->latest('scheduled_at')->get(),
            'appointment' => $this->appointmentId !== null ? $child->appointments()->find($this->appointmentId) : null,
            'history' => $this->includeHistory ? app(DevelopmentalTimeline::class)->for($child)->values() : collect(),
            'questions' => array_values(array_filter(array_map('trim', preg_split('/\R/', $this->questions) ?: []), fn (string $line): bool => $line !== '')),
            'notes' => trim($this->notes),
            'generatedAt' => now(),
            'generatedBy' => $this->user()->name,
        ];
    }
}
