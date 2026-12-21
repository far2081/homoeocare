<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Models\ClinicBranch;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorSubscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DoctorOnboardingEnhancementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_and_how_it_works_pages_explain_onboarding_and_nch_independence(): void
    {
        $this->get(route('doctors.register'))
            ->assertOk()
            ->assertSee('Before You Apply')
            ->assertSee('NCH Registration Certificate')
            ->assertSee('not officially affiliated with or endorsed by the National Council for Homoeopathy');

        $this->get(route('how-it-works'))
            ->assertOk()
            ->assertSee('Document Verification')
            ->assertSee('Super Admin Approval')
            ->assertSee('Profile Publication')
            ->assertSee('Subscription Process')
            ->assertSee('not officially affiliated with or endorsed by NCH')
            ->assertSee(route('doctors.register'), false);
    }

    public function test_doctor_onboarding_checklist_tracks_real_records_and_hides_at_100_percent(): void
    {
        $user = User::factory()->create(['role' => 'doctor']);
        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Onboard Test',
            'slug' => 'dr-onboard-' . $user->id,
            'email' => $user->email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-OB-1',
            'city' => 'Lahore',
            'clinic_name' => 'Onboard Clinic',
            'clinic_address' => 'Gulberg',
            'areas_of_practice' => 'General',
            'bio' => null,
            'consultation_fee' => null,
            'application_status' => 'approved',
            'nch_verification_status' => 'unverified',
        ]);

        $this->actingAs($user);

        Livewire::test(DoctorDashboard::class)
            ->assertSee('Complete Your Practice Onboarding')
            ->assertViewHas('onboardingSteps', fn (array $steps) => count($steps) === 4)
            ->assertViewHas('optionalSetupSteps', fn (array $steps) => count($steps) === 2)
            ->assertViewHas('onboardingProgress', 0);

        // Complete all 6 onboarding items using real DB records
        $doctor->update([
            'bio' => 'Experienced homeopathic physician.',
            'consultation_fee' => 1500,
            'nch_verification_status' => 'pending_review',
        ]);

        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => 1,
            'start_time' => '10:00',
            'end_time' => '14:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'is_active' => true,
        ]);

        ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Main Branch',
            'address' => 'Gulberg III',
            'city' => 'Lahore',
            'contact_number' => '03001112223',
            'is_active' => true,
        ]);

        $plan = SubscriptionPlan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_pkr' => 1000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        DoctorSubscription::create([
            'doctor_id' => $doctor->id,
            'subscription_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $this->actingAs($user->fresh());

        Livewire::test(DoctorDashboard::class)
            ->assertViewHas('onboardingProgress', 100)
            ->assertDontSee('Complete Your Practice Onboarding');

        $this->assertNotNull($doctor->fresh()->onboarding_completed_at);
    }

    public function test_admin_overview_counts_incomplete_and_completed_onboarding_without_overlap(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $u1 = User::factory()->create(['role' => 'doctor']);
        $u2 = User::factory()->create(['role' => 'doctor']);

        Doctor::create([
            'user_id' => $u1->id,
            'full_name' => 'Dr. Incomplete',
            'slug' => 'dr-inc-' . $u1->id,
            'email' => $u1->email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-I-1',
            'city' => 'Karachi',
            'clinic_name' => 'Inc Clinic',
            'clinic_address' => 'Clifton',
            'areas_of_practice' => 'General',
            'application_status' => 'approved',
            'onboarding_completed_at' => null,
        ]);

        Doctor::create([
            'user_id' => $u2->id,
            'full_name' => 'Dr. Complete',
            'slug' => 'dr-cmp-' . $u2->id,
            'email' => $u2->email,
            'phone' => '03001112224',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-C-1',
            'city' => 'Karachi',
            'clinic_name' => 'Cmp Clinic',
            'clinic_address' => 'Clifton',
            'areas_of_practice' => 'General',
            'application_status' => 'approved',
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->assertViewHas('operationalStats', function (array $stats) {
                return $stats['incomplete_onboarding'] === 1
                    && $stats['completed_onboarding'] === 1;
            });
    }
}
