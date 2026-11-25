<?php

namespace App\Livewire\Support;

use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\SupportSource;
use App\Services\Support\SupportFinder;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Symfony\Component\HttpFoundation\Response;

/**
 * Find professional support: autism-related services near a postcode, district or the
 * parent's (optional, rounded) location. Only listings an administrator has checked on an
 * official register, with an autism-related service and its evidence, are shown. It lists
 * contacts only; it never books, recommends or assesses, and never sends child data anywhere.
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
     * Filter chips, each mapped to the autism-related services it includes.
     *
     * @var array<string, list<SupportSpecialty>>
     */
    public const TYPE_FILTERS = [
        'developmental_paediatrics' => [SupportSpecialty::DevelopmentalPaediatrics],
        'child_psychiatry' => [SupportSpecialty::ChildPsychiatry],
        'psychology' => [SupportSpecialty::ClinicalPsychology],
        'speech' => [SupportSpecialty::SpeechLanguageTherapy],
        'occupational' => [SupportSpecialty::OccupationalTherapy],
        'audiology' => [SupportSpecialty::Audiology],
        'early_intervention' => [SupportSpecialty::EarlyInterventionCentre],
        'other' => [SupportSpecialty::OtherDevelopmentalSupport],
    ];

    /**
     * The steps of the autism pathway offered as filters.
     */
    public const STAGES = [SupportStage::SpecialistAssessment, SupportStage::AlliedHealth, SupportStage::EarlyIntervention];

    #[Url]
    public string $place = '';

    #[Url]
    public string $stage = '';

    /** @var list<string> */
    #[Url]
    public array $types = [];

    #[Url]
    public int $radius = 50;

    /**
     * The device location, already rounded to about one kilometre. Kept only in this page.
     */
    public ?float $nearLatitude = null;

    public ?float $nearLongitude = null;

    /**
     * Only parents use this page.
     */
    public function mount(): void
    {
        abort_unless($this->user()->activeMembership?->isParent() ?? false, Response::HTTP_FORBIDDEN);
    }

    /**
     * Search from a typed postcode, district or place.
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
     * Render the component.
     */
    public function render(SupportFinder $finder): View
    {
        $stage = SupportStage::tryFrom($this->stage);
        $stage = in_array($stage, self::STAGES, true) ? $stage : null;
        $chosen = array_values(array_intersect($this->types, array_keys(self::TYPE_FILTERS)));
        $radius = in_array($this->radius, [10, 25, 50, 100], true) ? $this->radius : 50;

        $specialties = [];

        foreach ($chosen as $key) {
            foreach (self::TYPE_FILTERS[$key] as $specialty) {
                if (! in_array($specialty, $specialties, true)) {
                    $specialties[] = $specialty;
                }
            }
        }

        $origin = match (true) {
            $this->nearLatitude !== null && $this->nearLongitude !== null => $finder->fromDevice($this->nearLatitude, $this->nearLongitude),
            trim($this->place) !== '' => $finder->resolve($this->place),
            default => null,
        };

        // One extra row tells us whether more places exist beyond what is shown.
        $results = $origin !== null
            ? $finder->near($origin, $stage, $specialties === [] ? SupportSpecialty::autismRelated() : $specialties, false, $radius, self::RESULT_LIMIT + 1, verifiedOnly: true)
            : collect();
        $hasMore = $results->count() > self::RESULT_LIMIT;
        $results = $results->take(self::RESULT_LIMIT);

        return view('livewire.support.find-support', [
            'origin' => $origin,
            'searched' => $origin !== null || trim($this->place) !== '',
            'hasMore' => $hasMore,
            'results' => $results,
            'verifiedCount' => $finder->verifiedAutismListingCount(),
            'stages' => self::STAGES,
            'typeFilters' => self::TYPE_FILTERS,
            'professionals' => SupportSpecialty::autismRelated(),
            'mapPoints' => $results->map(fn (array $row): array => [
                'name' => $row['provider']->name,
                'lat' => $row['provider']->latitude,
                'lng' => $row['provider']->longitude,
                'distance' => $row['distance'],
            ])->values()->all(),
            'directories' => SupportSource::query()
                ->where('permission_status', SourcePermission::LinkOnly)
                ->whereNotNull('url')
                ->orderByDesc('is_register')
                ->orderBy('name')
                ->get(),
            'mapTiles' => config('services.map_tiles'),
        ]);
    }
}
