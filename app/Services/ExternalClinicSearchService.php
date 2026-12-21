<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ExternalClinicSearchService
{
    /**
     * Search publicly listed external homeopathic clinics via Google Places API (Text Search).
     * Never stores external listings permanently in the database.
     *
     * @param  Collection<int, \App\Models\Doctor>  $registeredDoctors
     * @return array{configured: bool, results: array<int, array<string, ?string>>, error: ?string}
     */
    public function search(string $search = '', string $city = '', ?Collection $registeredDoctors = null): array
    {
        $apiKey = config('services.google_places.key');

        if (empty($apiKey)) {
            return [
                'configured' => false,
                'results' => [],
                'error' => null,
            ];
        }

        $cleanSearch = trim($search);
        $cleanCity = trim($city);
        $textQuery = trim(
            'homeopathic clinic ' .
            ($cleanSearch !== '' ? $cleanSearch . ' ' : '') .
            ($cleanCity !== '' ? 'in ' . $cleanCity . ', Pakistan' : 'in Pakistan')
        );

        $cacheKey = 'external_clinics_' . md5(strtolower($textQuery));
        $ttl = max(60, (int) config('services.google_places.cache_ttl', 3600));

        try {
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                return [
                    'configured' => true,
                    'results' => $this->deduplicate($cached, $registeredDoctors),
                    'error' => null,
                ];
            }

            $endpoint = config('services.google_places.endpoint', 'https://places.googleapis.com/v1/places:searchText');

            $response = Http::timeout(8)
                ->withHeaders([
                    'X-Goog-Api-Key' => $apiKey,
                    'X-Goog-FieldMask' => 'places.id,places.displayName,places.formattedAddress,places.nationalPhoneNumber,places.googleMapsUri,places.websiteUri',
                ])
                ->post($endpoint, [
                    'textQuery' => $textQuery,
                    'regionCode' => 'PK',
                    'maxResultCount' => 9,
                ]);

            if ($response->failed()) {
                return [
                    'configured' => true,
                    'results' => [],
                    'error' => 'External clinic directory is temporarily unavailable. Showing HOMEOCARE registered doctors.',
                ];
            }

            $places = $response->json('places', []);
            if (!is_array($places)) {
                $places = [];
            }

            $mapped = [];
            foreach ($places as $place) {
                $name = $place['displayName']['text'] ?? null;
                $address = $place['formattedAddress'] ?? null;
                if (empty($name) || empty($address)) {
                    continue;
                }

                $mapped[] = [
                    'external_id' => $place['id'] ?? md5($name . $address),
                    'name' => $name,
                    'address' => $address,
                    'phone' => $place['nationalPhoneNumber'] ?? null,
                    'map_url' => $place['googleMapsUri'] ?? null,
                    'website' => $place['websiteUri'] ?? null,
                    'source' => 'Google Places',
                    'badge' => 'External Listing – Not Verified by HOMEOCARE',
                ];
            }

            Cache::put($cacheKey, $mapped, $ttl);

            return [
                'configured' => true,
                'results' => $this->deduplicate($mapped, $registeredDoctors),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            report($e);

            return [
                'configured' => true,
                'results' => [],
                'error' => 'External clinic directory is temporarily unavailable. Showing HOMEOCARE registered doctors.',
            ];
        }
    }

    /**
     * Remove duplicate external entries and clinics already registered on HOMEOCARE.
     *
     * @param  array<int, array<string, ?string>>  $items
     * @param  Collection<int, \App\Models\Doctor>|null  $registeredDoctors
     * @return array<int, array<string, ?string>>
     */
    protected function deduplicate(array $items, ?Collection $registeredDoctors): array
    {
        $registeredKeys = collect($registeredDoctors ?? [])
            ->map(fn ($doc) => strtolower(trim($doc->clinic_name . '|' . $doc->city)))
            ->all();

        $seen = [];
        $unique = [];

        foreach ($items as $item) {
            $key = strtolower(trim(($item['name'] ?? '') . '|' . ($item['address'] ?? '')));
            if (isset($seen[$key])) {
                continue;
            }

            $clinicNameLower = strtolower(trim($item['name'] ?? ''));
            $alreadyRegistered = collect($registeredKeys)->contains(
                fn (string $reg) => $clinicNameLower !== '' && str_starts_with($reg, $clinicNameLower . '|')
            );

            if ($alreadyRegistered) {
                continue;
            }

            $seen[$key] = true;
            $unique[] = $item;
        }

        return $unique;
    }
}
