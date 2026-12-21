<?php

namespace Tests\Feature;

use App\Livewire\DoctorDirectory;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class HybridDoctorSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        RateLimiter::clear('overpass-api-throttle');
    }

    private function createRegisteredDoctor(string $clinicName = 'Al-Shifa Homeo Clinic', string $nchStatus = 'verified'): Doctor
    {
        return Doctor::create([
            'full_name' => 'Dr. Tariq Qureshi',
            'slug' => Doctor::generateUniqueSlug('Dr. Tariq Qureshi ' . uniqid()),
            'email' => 'tariq' . uniqid() . '@clinic.pk',
            'phone' => '+92 300 2145890',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-' . rand(1000, 9999),
            'city' => 'Karachi',
            'clinic_name' => $clinicName,
            'clinic_address' => 'Clifton Block 5, Karachi',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => 'approved',
            'nch_verification_status' => $nchStatus,
        ]);
    }

    public function test_overpass_external_clinics_appear_when_no_registered_doctors_exist(): void
    {
        config()->set('services.external_clinics.provider', 'overpass');

        Http::fake([
            'https://overpass-api.de/*' => Http::response([
                'elements' => [
                    [
                        'type' => 'node',
                        'id' => 101,
                        'lat' => 24.8138,
                        'lon' => 67.0299,
                        'tags' => [
                            'name' => 'Clifton Classical Homeopathy',
                            'addr:suburb' => 'Clifton',
                            'addr:city' => 'Karachi',
                            'phone' => '021-35830000',
                            'website' => 'https://cliftonhomeo.example.pk',
                        ],
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('HOMEOCARE Registered Doctors')
            ->assertSee('External Homeopathic Clinics')
            ->assertSee('OpenStreetMap')
            ->assertSee('Clifton Classical Homeopathy')
            ->assertSee('External Listing – Not Verified by HOMEOCARE')
            ->assertSee('Claim this clinic / Join HOMEOCARE')
            ->assertDontSee('Request Appointment')
            ->assertDontSee('NCH Verified');
    }

    public function test_both_registered_and_external_results_display_with_deduplication(): void
    {
        config()->set('services.external_clinics.provider', 'overpass');

        $this->createRegisteredDoctor('Al-Shifa Homeo Clinic', 'verified');

        Http::fake([
            'https://overpass-api.de/*' => Http::response([
                'elements' => [
                    [
                        'type' => 'node',
                        'id' => 201,
                        'lat' => 24.81,
                        'lon' => 67.03,
                        'tags' => [
                            'name' => 'Al-Shifa Homeo Clinic',
                            'addr:city' => 'Karachi',
                        ],
                    ],
                    [
                        'type' => 'node',
                        'id' => 202,
                        'lat' => 24.92,
                        'lon' => 67.09,
                        'tags' => [
                            'name' => 'Gulshan Homeo Center',
                            'addr:suburb' => 'Gulshan-e-Iqbal',
                            'addr:city' => 'Karachi',
                        ],
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('Dr. Tariq Qureshi')
            ->assertSee('NCH Verified')
            ->assertSee('Gulshan Homeo Center')
            ->assertSee('External Listing – Not Verified by HOMEOCARE')
            ->assertViewHas('externalClinics', fn ($items) => count($items) === 1 && $items[0]['name'] === 'Gulshan Homeo Center');
    }

    public function test_empty_external_results_show_honest_message_and_registration_invitation(): void
    {
        config()->set('services.external_clinics.provider', 'overpass');

        $this->createRegisteredDoctor();

        Http::fake([
            'https://overpass-api.de/*' => Http::response(['elements' => []], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Multan')
            ->assertSee('No publicly mapped external homeopathic clinics were found on OpenStreetMap')
            ->assertSee('Join HOMEOCARE Pakistan');
    }

    public function test_external_api_failure_and_rate_limiting_gracefully_preserve_registered_doctors(): void
    {
        config()->set('services.external_clinics.provider', 'overpass');

        $this->createRegisteredDoctor('Al-Shifa Homeo Clinic', 'unverified');

        Http::fake([
            'https://overpass-api.de/*' => Http::response(['error' => 'timeout'], 504),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('Dr. Tariq Qureshi')
            ->assertSee('NCH Not Independently Verified')
            ->assertDontSee('NCH Verified')
            ->assertSee('External OpenStreetMap clinic lookup is temporarily unavailable');

        // Exhaust throttle (max 2 attempts) -> 3rd attempt throttled cleanly
        Livewire::test(DoctorDirectory::class)->set('city', 'Lahore');
        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Islamabad')
            ->assertSee('temporarily throttled');
    }

    public function test_disabled_external_provider_makes_no_external_http_requests(): void
    {
        config()->set('services.external_clinics.provider', 'disabled');
        Http::fake();

        $this->createRegisteredDoctor();

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('Dr. Tariq Qureshi')
            ->assertDontSee('External Homeopathic Clinics');

        Http::assertNothingSent();
    }
}
