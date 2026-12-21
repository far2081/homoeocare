<?php

namespace Tests\Feature;

use App\Livewire\DoctorDirectory;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class PublicDirectoryEnhancementTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorRecord(string $name, string $status = 'approved', bool $isDemo = false, string $city = 'Lahore'): Doctor
    {
        $user = User::factory()->create(['role' => 'doctor', 'name' => $name]);

        return Doctor::create([
            'user_id' => $user->id,
            'full_name' => $name,
            'slug' => str($name)->slug() . '-' . $user->id,
            'email' => $user->email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-' . $user->id,
            'city' => $city,
            'clinic_name' => $name . ' Clinic',
            'clinic_address' => 'Main Road',
            'areas_of_practice' => 'General Homeopathy',
            'application_status' => $status,
            'is_demo' => $isDemo,
        ]);
    }

    public function test_only_approved_doctors_appear_publicly_and_pending_or_rejected_are_excluded(): void
    {
        $approved = $this->createDoctorRecord('Dr. Approved One', 'approved');
        $pending = $this->createDoctorRecord('Dr. Pending Two', 'pending');
        $rejected = $this->createDoctorRecord('Dr. Rejected Three', 'rejected');

        Livewire::test(DoctorDirectory::class)
            ->assertSee($approved->full_name)
            ->assertDontSee($pending->full_name)
            ->assertDontSee($rejected->full_name);
    }

    public function test_demo_doctors_do_not_appear_in_production_public_listings(): void
    {
        $realDoc = $this->createDoctorRecord('Dr. Real Practitioner', 'approved', false);
        $demoDoc = $this->createDoctorRecord('Dr. Demo Sample', 'approved', true);

        // Simulate production environment
        app()->detectEnvironment(fn () => 'production');

        Livewire::test(DoctorDirectory::class)
            ->assertSee($realDoc->full_name)
            ->assertDontSee($demoDoc->full_name);

        // Unapproved or demo-excluded slug still cannot be viewed or booked directly in production
        $this->get(route('doctors.show', $demoDoc->slug))
            ->assertNotFound();

        $this->get(route('doctors.show', 'non-existent-external-clinic'))
            ->assertNotFound();
    }

    public function test_empty_registered_directory_shows_honest_message_and_keeps_external_listings_separate(): void
    {
        Cache::flush();
        $demoDoc = $this->createDoctorRecord('Dr. Local Demo Hidden', 'approved', true, 'Quetta');

        app()->detectEnvironment(fn () => 'local');

        Http::fake([
            'overpass-api.de/*' => Http::response([
                'elements' => [
                    [
                        'type' => 'node',
                        'id' => 889900,
                        'lat' => 30.1798,
                        'lon' => 66.9750,
                        'tags' => [
                            'name' => 'Quetta Homeo Clinic',
                            'amenity' => 'clinic',
                        ],
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Quetta')
            ->assertDontSee($demoDoc->full_name)
            ->assertSee('No approved HOMEOCARE doctors are currently available in this area.')
            ->assertSee('Quetta Homeo Clinic')
            ->assertSee('External Listing – Not Verified by HOMEOCARE');
    }

    public function test_external_osm_listings_show_required_unverified_labels_and_never_fabricate_missing_fields(): void
    {
        Cache::flush();

        Http::fake([
            'overpass-api.de/*' => Http::response([
                'elements' => [
                    [
                        'type' => 'node',
                        'id' => 991122,
                        'lat' => 31.5204,
                        'lon' => 74.3587,
                        'tags' => [
                            'name' => 'Lahore Classical Homeo Clinic',
                            'amenity' => 'clinic',
                            'healthcare:speciality' => 'homeopathy',
                            'addr:city' => 'Lahore',
                        ],
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Lahore')
            ->set('listingType', 'external')
            ->assertSee('Lahore Classical Homeo Clinic')
            ->assertSee('External Listing – Not Verified by HOMEOCARE')
            ->assertSee('Publicly mapped information. Not registered with or verified by HOMEOCARE.')
            ->assertDontSee('Phone:')
            ->assertDontSee('Website')
            ->assertDontSee('View Profile');
    }

    public function test_listing_type_filter_separates_registered_and_external_results(): void
    {
        Cache::flush();
        $doc = $this->createDoctorRecord('Dr. Sialkot Homeo', 'approved', false, 'Sialkot');

        Http::fake([
            'overpass-api.de/*' => Http::response([
                'elements' => [
                    [
                        'type' => 'node',
                        'id' => 556677,
                        'lat' => 32.4945,
                        'lon' => 74.5229,
                        'tags' => [
                            'name' => 'Sialkot Public Homeo Dispensary',
                            'amenity' => 'clinic',
                            'phone' => '052-4000000',
                        ],
                    ],
                ],
            ], 200),
        ]);

        Livewire::test(DoctorDirectory::class)
            ->set('city', 'Sialkot')
            ->set('listingType', 'registered')
            ->assertSee($doc->full_name)
            ->assertDontSee('Sialkot Public Homeo Dispensary')
            ->set('listingType', 'external')
            ->assertSee('Sialkot Public Homeo Dispensary')
            ->assertSee('052-4000000')
            ->assertDontSee($doc->full_name);
    }
}
