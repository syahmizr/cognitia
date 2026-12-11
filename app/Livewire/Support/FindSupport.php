<?php

namespace App\Livewire\Support;

use App\Actions\Support\ReportProviderCorrection;
use App\Enums\CorrectionIssue;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use App\Services\Support\SupportFinder;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Symfony\Component\HttpFoundation\Response;

/**
 * Find professional support: government health facilities on the autism pathway near a
 * postcode, district, town or the parent's (optional, rounded) location, from the Ministry of
 * Health facility list held in Cognitia's own database. Each place is labelled only with what
 * its facility type supports; nothing is claimed about autism services. The page lists contacts
 * only; it never books, recommends or assesses, and never sends child data anywhere.
 */
#[Title('Find professional support')]
class FindSupport extends Component
{
    use ResolvesLinkedChild;

    /**
     * The most places listed at once; the page says when there are more.
     */
    public const RESULT_LIMIT = 40;

    /**
     * Filter chips, each mapped to the services it includes.
     *
     * @var array<string, list<SupportSpecialty>>
     */
    public const TYPE_FILTERS = [
        'clinic' => [SupportSpecialty::GeneralChildHealth],
        'hospital' => [SupportSpecialty::HospitalSpecialistServices],
        'paediatrics' => [SupportSpecialty::Paediatrics, SupportSpecialty::DevelopmentalPaediatrics, SupportSpecialty::ChildPsychiatry],
        'psychology' => [SupportSpecialty::ClinicalPsychology],
        'speech' => [SupportSpecialty::SpeechLanguageTherapy],
        'occupational' => [SupportSpecialty::OccupationalTherapy],
        'audiology' => [SupportSpecialty::Audiology],
        'early_intervention' => [SupportSpecialty::EarlyInterventionCentre, SupportSpecialty::OtherDevelopmentalSupport],
        'pdk' => [SupportSpecialty::CommunityRehabilitation],
        'pks' => [SupportSpecialty::DisabilityServiceCentre],
        'community' => [SupportSpecialty::WelfareServices, SupportSpecialty::FamilySupportOrganisation],
    ];

    /**
     * The filter chips for community support, shown apart from healthcare.
     *
     * @var list<string>
     */
    public const COMMUNITY_FILTERS = ['pdk', 'pks', 'community'];

    /**
     * Linked directories for community and welfare support rather than healthcare.
     *
     * @var list<string>
     */
    public const COMMUNITY_SOURCES = ['jkm-pdk', 'jkm-pkmd', 'jkm-oku-services', 'nasom'];

    /**
     * Every step results are grouped under, in the order families usually meet them.
     */
    public const GROUPS = [SupportStage::InitialScreening, SupportStage::SpecialistAssessment, SupportStage::AlliedHealth, SupportStage::EarlyIntervention, SupportStage::CommunitySupport];

    /**
     * The steps of the pathway the government facility list covers.
     */
    public const STAGES = [SupportStage::InitialScreening, SupportStage::SpecialistAssessment];

    #[Url]
    public string $place = '';

    #[Url]
    public string $stage = '';

    /** @var list<string> */
    #[Url]
    public array $types = [];

    #[Url]
    public int $radius = 25;

    /**
     * The device location, already rounded to about one kilometre. Kept only in this page.
     */
    public ?float $nearLatitude = null;

    public ?float $nearLongitude = null;

    /**
     * The listing the parent is reporting a problem with.
     */
    #[Locked]
    public ?int $reportingProviderId = null;

    public string $reportIssue = '';

    public string $reportDetails = '';

    /**
     * Only parents use this page.
     */
    public function mount(): void
    {
        abort_unless($this->linkedMembership()->isParent(), Response::HTTP_FORBIDDEN);
    }

    /**
     * Search from a typed postcode, district or town.
     */
    public function search(): void
    {
        $this->validate(['place' => ['required', 'string', 'min:2', 'max:100']], [
            'place.required' => __('Enter a postcode, district or town.'),
        ]);

        $this->reset('nearLatitude', 'nearLongitude');
    }

    /**
     * Search from the device location, which the browser shares only after the parent agrees.
     * The coordinates are rounded before they reach this method and are never stored.
     */
    public function useLocation(float $latitude, float $longitude): void
    {
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return;
        }

        $this->nearLatitude = round($latitude, 2);
        $this->nearLongitude = round($longitude, 2);
        $this->place = '';
    }

    /**
     * Forget the device location.
     */
    public function clearLocation(): void
    {
        $this->reset('nearLatitude', 'nearLongitude');
    }

    /**
     * Save a place to the parent's list, or remove it.
     */
    public function toggleSaved(int $providerId): void
    {
        $provider = SupportProvider::query()->active()->findOrFail($providerId);

        $result = $this->user()->savedSupportProviders()->toggle($provider->id);

        Flux::toast(text: $result['attached'] !== [] ? __('Saved to your places.') : __('Removed from your places.'));
    }

    /**
     * Open the "report a problem" form for one listing.
     */
    public function startReport(int $providerId): void
    {
        $this->reportingProviderId = SupportProvider::query()->active()->findOrFail($providerId)->id;
        $this->reset('reportIssue', 'reportDetails');
        $this->resetValidation();
    }

    /**
     * Send the report to the administrators. The listing itself is not changed until they check it.
     */
    public function submitReport(ReportProviderCorrection $reportCorrection): void
    {
        $provider = SupportProvider::query()->active()->findOrFail($this->reportingProviderId);

        $validated = $this->validate([
            'reportIssue' => ['required', Rule::enum(CorrectionIssue::class)],
            'reportDetails' => ['nullable', 'string', 'max:1000'],
        ], [
            'reportIssue.required' => __('Choose what is wrong.'),
        ]);

        $reportCorrection->handle($this->user(), $provider, CorrectionIssue::from($validated['reportIssue']), $validated['reportDetails'] ?: null);

        $this->reset('reportingProviderId', 'reportIssue', 'reportDetails');
        Flux::modal('report-provider')->close();
        Flux::toast(text: __('Thank you. An administrator will check this listing.'));
    }

    /**
     * Render the component.
     */
    public function render(SupportFinder $finder): View
    {
        $stage = SupportStage::tryFrom($this->stage);
        $stage = in_array($stage, self::STAGES, true) ? $stage : null;
        $chosen = array_values(array_intersect($this->types, array_keys(self::TYPE_FILTERS)));
        $radius = in_array($this->radius, [10, 25, 50], true) ? $this->radius : 25;

        $specialties = [];

        foreach ($chosen as $key) {
            foreach (self::TYPE_FILTERS[$key] as $specialty) {
                $specialties[] = $specialty;
            }
        }

        $origin = match (true) {
            $this->nearLatitude !== null && $this->nearLongitude !== null => $finder->fromDevice($this->nearLatitude, $this->nearLongitude),
            trim($this->place) !== '' => $finder->resolve($this->place),
            default => null,
        };

        // One extra row tells us whether more places exist beyond what is shown.
        $results = $origin !== null
            ? $finder->near($origin, $stage, $specialties, false, $radius, self::RESULT_LIMIT + 1)
            : collect();
        $hasMore = $results->count() > self::RESULT_LIMIT;
        $results = $results->take(self::RESULT_LIMIT);

        // How many places nearby belong to each step, for the step cards (ignoring the step filter).
        $stageCounts = [];

        if ($origin !== null) {
            foreach (self::STAGES as $stageOption) {
                $stageCounts[$stageOption->value] = $stage === $stageOption
                    ? $results->count()
                    : $finder->near($origin, $stageOption, $specialties, false, $radius, self::RESULT_LIMIT + 1)->count();
            }
        }

        $savedIds = $this->user()->savedSupportProviders()->pluck('support_providers.id')->all();

        return view('livewire.support.find-support', [
            'savedIds' => $savedIds,
            'savedProviders' => $this->user()->savedSupportProviders()->active()->with('source')->orderBy('name')->get(),
            'groups' => self::GROUPS,
            'communityFilters' => self::COMMUNITY_FILTERS,
            'issues' => CorrectionIssue::cases(),
            'reportingProvider' => $this->reportingProviderId !== null ? SupportProvider::query()->find($this->reportingProviderId) : null,
            'origin' => $origin,
            'searched' => $origin !== null || trim($this->place) !== '',
            'hasMore' => $hasMore,
            'results' => $results,
            'stageCounts' => $stageCounts,
            'resultsByStage' => collect(self::GROUPS)
                ->mapWithKeys(fn (SupportStage $stageOption): array => [$stageOption->value => $results->filter(fn (array $row): bool => $row['provider']->services->contains(fn ($service) => $service->stage === $stageOption))->values()])
                ->filter(fn ($rows) => $rows->isNotEmpty()),
            'stages' => self::STAGES,
            'typeFilters' => self::TYPE_FILTERS,
            'professionals' => array_values(array_filter(SupportSpecialty::autismRelated(), fn (SupportSpecialty $specialty): bool => $specialty !== SupportSpecialty::OtherDevelopmentalSupport)),
            'mapPoints' => $results->map(fn (array $row): array => [
                'name' => $row['provider']->name,
                'lat' => $row['provider']->latitude,
                'lng' => $row['provider']->longitude,
                'distance' => $row['distance'],
                // Each step keeps its own colour on the map.
                'tone' => match ($row['provider']->services->first()?->stage) {
                    SupportStage::SpecialistAssessment => 'screen',
                    SupportStage::AlliedHealth, SupportStage::EarlyIntervention => 'obs',
                    SupportStage::CommunitySupport => 'signal',
                    default => 'child',
                },
            ])->values()->all(),
            'directories' => SupportSource::query()
                ->where('permission_status', SourcePermission::LinkOnly)
                ->whereNotNull('url')
                ->whereNotIn('key', self::COMMUNITY_SOURCES)
                ->orderByDesc('is_register')
                ->orderBy('name')
                ->get(),
            'communityDirectories' => SupportSource::query()
                ->whereIn('key', self::COMMUNITY_SOURCES)
                ->whereNotNull('url')
                ->orderBy('name')
                ->get(),
            'mapTiles' => config('services.map_tiles'),
        ]);
    }
}
