<?php

namespace App\Services\Support;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use Illuminate\Support\Collection;

/**
 * Finds support listings near a place. The starting point comes from a postcode, a district
 * or state name, a typed place name, or a rounded device location; it is used for this search
 * only and never stored.
 */
class SupportFinder
{
    /**
     * Mean radius of the Earth in kilometres.
     */
    private const EARTH_RADIUS_KM = 6371.0;

    /**
     * Create a new class instance.
     */
    public function __construct(private PlaceGeocoder $geocoder) {}

    /**
     * Work out the starting point for a typed search.
     *
     * @return array{latitude: float, longitude: float, label: string}|null
     */
    public function resolve(string $query): ?array
    {
        $query = trim($query);

        if ($query === '') {
            return null;
        }

        if (preg_match('/^\d{5}$/', $query) === 1) {
            return $this->fromPostcode($query);
        }

        return $this->fromArea($query) ?? $this->fromTown($query) ?? $this->geocoder->geocode($query);
    }

    /**
     * The centre of the facilities whose address or name mentions a town (for example "Bangi"),
     * so most town searches are answered from Cognitia's own data without an outside service.
     *
     * @return array{latitude: float, longitude: float, label: string}|null
     */
    private function fromTown(string $town): ?array
    {
        if (mb_strlen($town) < 3) {
            return null;
        }

        $term = '%'.mb_strtolower($town).'%';

        $matches = SupportProvider::query()
            ->active()
            ->whereNotNull('latitude')
            ->where(fn ($query) => $query->whereRaw('LOWER(address) LIKE ?', [$term])->orWhereRaw('LOWER(name) LIKE ?', [$term]))
            ->limit(50)
            ->get(['latitude', 'longitude']);

        if ($matches->isEmpty()) {
            return null;
        }

        return [
            'latitude' => round((float) $matches->avg('latitude'), 6),
            'longitude' => round((float) $matches->avg('longitude'), 6),
            'label' => mb_convert_case($town, MB_CASE_TITLE, 'UTF-8'),
        ];
    }

    /**
     * A starting point from the device, rounded to about one kilometre.
     *
     * @return array{latitude: float, longitude: float, label: string}
     */
    public function fromDevice(float $latitude, float $longitude): array
    {
        return ['latitude' => round($latitude, 2), 'longitude' => round($longitude, 2), 'label' => __('Your approximate location')];
    }

    /**
     * Listings near a point, nearest first, each with its distance in kilometres.
     *
     * Type filters match any of the chosen kinds: listings offering one of the specialties,
     * or (when asked) any government facility.
     *
     * @param  array{latitude: float, longitude: float}  $origin
     * @param  list<SupportSpecialty>  $specialties
     * @return Collection<int, array{provider: SupportProvider, distance: float}>
     */
    public function near(array $origin, ?SupportStage $stage = null, array $specialties = [], bool $includeGovernment = false, int $radiusKm = 25, int $limit = 40, bool $verifiedOnly = false): Collection
    {
        // A cheap bounding box first, then the exact distance.
        $latitudeSpan = $radiusKm / 111.0;
        $longitudeSpan = $radiusKm / max(1.0, 111.0 * cos(deg2rad($origin['latitude'])));
        $specialtyValues = array_map(fn (SupportSpecialty $specialty): string => $specialty->value, $specialties);

        return SupportProvider::query()
            ->active()
            ->with(['services', 'source'])
            ->whereBetween('latitude', [$origin['latitude'] - $latitudeSpan, $origin['latitude'] + $latitudeSpan])
            ->whereBetween('longitude', [$origin['longitude'] - $longitudeSpan, $origin['longitude'] + $longitudeSpan])
            ->when($verifiedOnly, fn ($query) => $query->where('verification_status', ProviderVerification::VerifiedOnRegister))
            ->when($stage !== null, fn ($query) => $query->whereHas('services', fn ($services) => $services->where('stage', $stage?->value)))
            ->when($specialtyValues !== [] || $includeGovernment, fn ($query) => $query->where(function ($kinds) use ($specialtyValues, $includeGovernment): void {
                $kinds
                    ->when($specialtyValues !== [], fn ($inner) => $inner->orWhereHas('services', fn ($services) => $services->whereIn('specialty', $specialtyValues)))
                    ->when($includeGovernment, fn ($inner) => $inner->orWhereIn('provider_type', [ProviderType::GovernmentFacility->value, ProviderType::Hospital->value]));
            }))
            ->get()
            ->map(fn (SupportProvider $provider): array => [
                'provider' => $provider,
                'distance' => $this->distanceKm($origin['latitude'], $origin['longitude'], (float) $provider->latitude, (float) $provider->longitude),
            ])
            ->filter(fn (array $row): bool => $row['distance'] <= $radiusKm)
            ->sortBy('distance')
            ->take($limit)
            ->values();
    }

    /**
     * Great-circle distance between two points, in kilometres.
     */
    public function distanceKm(float $fromLatitude, float $fromLongitude, float $toLatitude, float $toLongitude): float
    {
        $latitudeDelta = deg2rad($toLatitude - $fromLatitude);
        $longitudeDelta = deg2rad($toLongitude - $fromLongitude);

        $a = sin($latitudeDelta / 2) ** 2
            + cos(deg2rad($fromLatitude)) * cos(deg2rad($toLatitude)) * sin($longitudeDelta / 2) ** 2;

        return round(self::EARTH_RADIUS_KM * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
    }

    /**
     * The centre of a postcode, or of nearby postcodes sharing its first three digits.
     *
     * @return array{latitude: float, longitude: float, label: string}|null
     */
    private function fromPostcode(string $postcode): ?array
    {
        $area = PostcodeArea::query()->find($postcode);

        if ($area !== null) {
            return ['latitude' => $area->latitude, 'longitude' => $area->longitude, 'label' => trim($postcode.' '.($area->district ?? ''))];
        }

        $nearby = PostcodeArea::query()->where('postcode', 'like', substr($postcode, 0, 3).'%')->get();

        if ($nearby->isEmpty()) {
            return null;
        }

        return [
            'latitude' => round((float) $nearby->avg('latitude'), 6),
            'longitude' => round((float) $nearby->avg('longitude'), 6),
            'label' => __(':postcode (approximate area)', ['postcode' => $postcode]),
        ];
    }

    /**
     * The centre of a district or state named in the MoH data.
     *
     * @return array{latitude: float, longitude: float, label: string}|null
     */
    private function fromArea(string $name): ?array
    {
        foreach (['district', 'state'] as $column) {
            $matches = PostcodeArea::query()->whereRaw("LOWER({$column}) = ?", [mb_strtolower($name)])->get();

            $first = $matches->first();

            if ($first !== null) {
                return [
                    'latitude' => round((float) $matches->avg('latitude'), 6),
                    'longitude' => round((float) $matches->avg('longitude'), 6),
                    'label' => (string) $first->{$column},
                ];
            }
        }

        return null;
    }
}
