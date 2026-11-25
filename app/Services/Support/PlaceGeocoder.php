<?php

namespace App\Services\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Turns a typed place name (for example "Bangi") into approximate coordinates with
 * OpenStreetMap's Nominatim, as a fallback when it is not a known postcode or district.
 *
 * Only the typed text is sent, never user, child or screening data. Results are cached for
 * 30 days, and calls are limited to one per second as Nominatim's usage policy requires.
 */
class PlaceGeocoder
{
    /**
     * Look up a place in Malaysia.
     *
     * @return array{latitude: float, longitude: float, label: string}|null
     */
    public function geocode(string $place): ?array
    {
        $place = trim($place);

        if (! config('services.nominatim.enabled') || mb_strlen($place) < 3) {
            return null;
        }

        $key = 'geocode:'.sha1(mb_strtolower($place));

        /** @var array{latitude: float, longitude: float, label: string}|false|null $cached */
        $cached = Cache::get($key);

        if ($cached !== null) {
            return $cached === false ? null : $cached;
        }

        if (RateLimiter::tooManyAttempts('nominatim', 1)) {
            return null;
        }

        RateLimiter::hit('nominatim', 1);

        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => (string) config('services.nominatim.user_agent')])
                ->get((string) config('services.nominatim.url'), [
                    'q' => $place,
                    'countrycodes' => 'my',
                    'format' => 'jsonv2',
                    'limit' => 1,
                ]);
        } catch (Throwable $exception) {
            // The message can contain the request URL, so only the error type is logged.
            Log::warning('Place lookup failed.', ['error' => $exception::class]);

            return null;
        }

        $first = $response->successful() ? ($response->json()[0] ?? null) : null;

        $result = is_array($first) && isset($first['lat'], $first['lon'])
            ? ['latitude' => (float) $first['lat'], 'longitude' => (float) $first['lon'], 'label' => (string) ($first['display_name'] ?? $place)]
            : false;

        Cache::put($key, $result, now()->addDays(30));

        return $result === false ? null : $result;
    }
}
