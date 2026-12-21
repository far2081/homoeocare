<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class ExternalClinicSearchService
{
    /**
     * Pre-mapped Pakistani city bounding boxes (south,west,north,east) to avoid Nominatim calls.
     *
     * @var array<string, string>
     */
    private const CITY_BBOX = [
        'karachi' => '24.75,66.90,25.05,67.25',
        'lahore' => '31.38,74.20,31.65,74.48',
        'islamabad' => '33.58,72.92,33.76,73.18',
        'rawalpindi' => '33.52,72.98,33.66,73.14',
        'faisalabad' => '31.34,73.00,31.50,73.18',
        'multan' => '30.12,71.38,30.28,71.56',
        'peshawar' => '33.94,71.44,34.08,71.64',
        'quetta' => '30.12,66.94,30.26,67.08',
        'sialkot' => '32.44,74.46,32.56,74.60',
        'gujranwala' => '32.10,74.12,32.24,74.26',
        'hyderabad' => '25.32,68.30,25.46,68.44',
        'abbottabad' => '34.10,73.16,34.22,73.28',
    ];

    /**
     * Search publicly mapped homeopathic clinics using zero-cost OpenStreetMap Overpass API.
     *
     * @param  Collection<int, \App\Models\Doctor>|null  $registeredDoctors
     * @return array{configured: bool, provider: string, results: array<int, array<string, mixed>>, error: ?string}
     */
    public function search(string $search = '', string $city = '', ?Collection $registeredDoctors = null): array
    {
        $provider = (string) config('services.external_clinics.provider', 'overpass');

        if ($provider === 'disabled' || $provider === '') {
            return [
                'configured' => false,
                'provider' => 'disabled',
                'results' => [],
                'error' => null,
            ];
        }

        $cleanSearch = trim($search);
        $cleanCity = trim($city);
        $cacheKey = 'osm_overpass_clinics_' . md5(strtolower($cleanCity . '|' . $cleanSearch));
        $ttl = max(60, (int) config('services.external_clinics.cache_ttl', 3600));

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return [
                'configured' => true,
                'provider' => 'overpass',
                'results' => $this->deduplicateAndFilter($cached, $cleanSearch, $registeredDoctors),
                'error' => null,
            ];
        }

        // Throttle outgoing requests to respect public Overpass community servers
        $throttleKey = 'overpass-api-throttle';
        $throttleSeconds = max(1, (int) config('services.external_clinics.throttle_seconds', 3));

        if (RateLimiter::tooManyAttempts($throttleKey, 2)) {
            return [
                'configured' => true,
                'provider' => 'overpass',
                'results' => [],
                'error' => 'External clinic search is temporarily throttled to respect OpenStreetMap server limits. Please try again in a few seconds.',
            ];
        }

        RateLimiter::hit($throttleKey, $throttleSeconds);

        try {
            $bbox = self::CITY_BBOX[strtolower($cleanCity)] ?? '23.60,60.87,37.08,77.84';
            $overpassQuery = <<<QL
[out:json][timeout:8];
(
  node["healthcare:speciality"~"homeopath|homoeopath",i]({$bbox});
  way["healthcare:speciality"~"homeopath|homoeopath",i]({$bbox});
  node["name"~"homeo|homoeo",i]["amenity"~"clinic|doctors|pharmacy",i]({$bbox});
  way["name"~"homeo|homoeo",i]["amenity"~"clinic|doctors|pharmacy",i]({$bbox});
  node["name"~"homeo|homoeo",i]["healthcare"~"clinic|doctor|centre|alternative",i]({$bbox});
  way["name"~"homeo|homoeo",i]["healthcare"~"clinic|doctor|centre|alternative",i]({$bbox});
);
out center 20;
QL;

            $endpoint = config('services.external_clinics.overpass_endpoint', 'https://overpass-api.de/api/interpreter');
            $timeout = max(3, (int) config('services.external_clinics.timeout', 8));

            $response = Http::timeout($timeout)
                ->asForm()
                ->withHeaders([
                    'User-Agent' => 'HOMEOCARE-Pakistan/1.0 (https://github.com/far2081/homoeocare)',
                ])
                ->post($endpoint, [
                    'data' => $overpassQuery,
                ]);

            if ($response->failed()) {
                return [
                    'configured' => true,
                    'provider' => 'overpass',
                    'results' => [],
                    'error' => 'External OpenStreetMap clinic lookup is temporarily unavailable. Showing HOMEOCARE registered doctors.',
                ];
            }

            $elements = $response->json('elements', []);
            if (!is_array($elements)) {
                $elements = [];
            }

            $mapped = [];
            foreach ($elements as $el) {
                $tags = $el['tags'] ?? [];
                $name = $tags['name'] ?? null;
                if (empty($name)) {
                    continue;
                }

                $lat = $el['lat'] ?? ($el['center']['lat'] ?? null);
                $lon = $el['lon'] ?? ($el['center']['lon'] ?? null);

                $addressParts = array_filter([
                    $tags['addr:housenumber'] ?? null,
                    $tags['addr:street'] ?? null,
                    $tags['addr:suburb'] ?? ($tags['addr:neighbourhood'] ?? null),
                    $tags['addr:city'] ?? ($cleanCity !== '' ? $cleanCity : null),
                    'Pakistan',
                ]);

                $address = implode(', ', $addressParts);
                $phone = $tags['phone'] ?? ($tags['contact:phone'] ?? null);
                $website = $tags['website'] ?? ($tags['contact:website'] ?? null);
                $mapUrl = ($lat !== null && $lon !== null)
                    ? "https://www.openstreetmap.org/?mlat={$lat}&mlon={$lon}#map=17/{$lat}/{$lon}"
                    : null;

                $mapped[] = [
                    'external_id' => ($el['type'] ?? 'node') . '-' . ($el['id'] ?? md5($name)),
                    'name' => $name,
                    'category' => $tags['healthcare'] ?? ($tags['amenity'] ?? null),
                    'address' => $address,
                    'phone' => $phone,
                    'website' => $website,
                    'map_url' => $mapUrl,
                    'lat' => $lat !== null ? (float) $lat : null,
                    'lon' => $lon !== null ? (float) $lon : null,
                    'source' => 'OpenStreetMap',
                    'badge' => 'External Listing – Not Verified by HOMEOCARE',
                    'disclaimer' => 'Publicly mapped information. Not registered with or verified by HOMEOCARE.',
                ];
            }

            Cache::put($cacheKey, $mapped, $ttl);

            return [
                'configured' => true,
                'provider' => 'overpass',
                'results' => $this->deduplicateAndFilter($mapped, $cleanSearch, $registeredDoctors),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'configured' => true,
                'provider' => 'overpass',
                'results' => [],
                'error' => 'External OpenStreetMap clinic lookup is temporarily unavailable. Showing HOMEOCARE registered doctors.',
            ];
        }
    }

    /**
     * Filter by keyword and remove duplicates / already-registered HOMEOCARE clinics.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @param  Collection<int, \App\Models\Doctor>|null  $registeredDoctors
     * @return array<int, array<string, mixed>>
     */
    protected function deduplicateAndFilter(array $items, string $search, ?Collection $registeredDoctors): array
    {
        $registeredClinics = collect($registeredDoctors ?? [])
            ->map(fn ($doc) => strtolower(trim((string) $doc->clinic_name)))
            ->filter()
            ->all();

        $searchLower = strtolower($search);
        $seen = [];
        $unique = [];

        foreach ($items as $item) {
            $nameLower = strtolower(trim((string) ($item['name'] ?? '')));
            $addressLower = strtolower(trim((string) ($item['address'] ?? '')));

            if ($searchLower !== '' && !str_contains($nameLower, $searchLower) && !str_contains($addressLower, $searchLower)) {
                continue;
            }

            $key = $item['external_id'] ?? md5($nameLower . '|' . $addressLower);
            if (isset($seen[$key]) || in_array($nameLower, $registeredClinics, true)) {
                continue;
            }

            $seen[$key] = true;
            $unique[] = $item;
        }

        return array_slice($unique, 0, 12);
    }
}
