<?php

namespace Tests\Feature;

use App\Livewire\DoctorDirectory;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class HybridDoctorSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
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

    public function test_external_clinics_appear_when_no_registered_doctors_exist(): void
    {
        config()->set('services.google_places.key', 'test-places-key');

        Http::fake([
            'https://places.googleapis.com/*' => Http::response([
                'places' => [
                    [
                        'id' => 'place-1',
                        'displayName' => ['text' => 'Clifton Classical Homeopathy'],
                        'formattedAddress' => 'Block 4, Clifton, Karachi, Pakistan',
                        'nationalPhoneNumber' => '021-35830000',
                        'googleMapsUri' => 'https://maps.google.com/?cid=123',
                        'websiteUri' => 'https://cliftonhomeo.example.pk',
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('HOMEOCARE Registered Doctors')
            ->assertSee('External Homeopathic Clinics')
            ->assertSee('Clifton Classical Homeopathy')
            ->assertSee('External Listing – Not Verified by HOMEOCARE')
            ->assertSee('Claim this clinic / Join HOMEOCARE')
            ->assertDontSee('Request Appointment')
            ->assertDontSee('NCH Verified');
    }

    public function test_both_registered_and_external_results_display_with_correct_labels_and_deduplication(): void
    {
        config()->set('services.google_places.key', 'test-places-key');

        $this->createRegisteredDoctor('Al-Shifa Homeo Clinic', 'verified');

        Http::fake([
            'https://places.googleapis.com/*' => Http::response([
                'places' => [
                    [
                        'id' => 'place-dup',
                        'displayName' => ['text' => 'Al-Shifa Homeo Clinic'],
                        'formattedAddress' => 'Clifton Block 5, Karachi',
                    ],
                    [
                        'id' => 'place-2',
                        'displayName' => ['text' => 'Gulshan Homeo Center'],
                        'formattedAddress' => 'Gulshan-e-Iqbal, Karachi',
                        'googleMapsUri' => 'https://maps.google.com/?cid=456',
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

    public function test_external_api_failure_gracefully_shows_registered_doctors_and_message(): void
    {
        config()->set('services.google_places.key', 'test-places-key');

        $this->createRegisteredDoctor('Al-Shifa Homeo Clinic', 'unverified');

        Http::fake([
            'https://places.googleapis.com/*' => Http::response(['error' => 'quota'], 500),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('Dr. Tariq Qureshi')
            ->assertSee('NCH Not Independently Verified')
            ->assertDontSee('NCH Verified')
            ->assertSee('External clinic directory is temporarily unavailable. Showing HOMEOCARE registered doctors.');
    }

    public function test_missing_api_key_gracefully_shows_registered_doctors_without_external_calls(): void
    {
        config()->set('services.google_places.key', null);
        Http::fake();

        $this->createRegisteredDoctor();

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Karachi')
            ->assertSee('Dr. Tariq Qureshi')
            ->assertDontSee('External Homeopathic Clinics');

        Http::assertNothingSent();
    }
}
