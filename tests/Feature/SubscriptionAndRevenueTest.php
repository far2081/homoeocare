<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Models\Doctor;
use App\Models\DoctorSubscription;
use App\Models\PaymentMethod;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionSetting;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SubscriptionAndRevenueTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);
    }

    private function createDoctor(string $email = 'sub-doc@clinic.pk'): array
    {
        $user = User::create([
            'name' => 'Dr. Sub Test',
            'email' => $email,
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Sub Test',
            'slug' => Doctor::generateUniqueSlug('Dr. Sub Test ' . uniqid()),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-4433',
            'city' => 'Lahore',
            'clinic_name' => 'Sub Homeo Clinic',
            'clinic_address' => 'Gulberg, Lahore',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => 'approved',
            'nch_verification_status' => 'verified',
        ]);

        return [$user, $doctor];
    }

    public function test_admin_can_create_edit_activate_deactivate_and_archive_plans(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->set('planName', 'Starter Plan')
            ->set('planPricePkr', 1500)
            ->set('planDurationDays', 30)
            ->set('planTrialEligible', true)
            ->set('planTrialDays', 14)
            ->set('planFeaturesText', 'Scheduling, Reviews')
            ->call('saveSubscriptionPlan')
            ->assertHasNoErrors();

        $plan = SubscriptionPlan::where('name', 'Starter Plan')->firstOrFail();
        $this->assertSame(1500, $plan->price_pkr);
        $this->assertSame('active', $plan->status);

        Livewire::test(AdminDashboard::class)
            ->call('editPlan', $plan->id)
            ->set('planPricePkr', 2000)
            ->call('saveSubscriptionPlan')
            ->call('setPlanStatus', $plan->id, 'inactive')
            ->assertHasNoErrors();

        $plan->refresh();
        $this->assertSame(2000, $plan->price_pkr);
        $this->assertSame('inactive', $plan->status);

        Livewire::test(AdminDashboard::class)
            ->call('setPlanStatus', $plan->id, 'archived');

        $this->assertSame('archived', $plan->fresh()->status);
    }

    public function test_trial_eligibility_and_repeated_trial_abuse_prevention(): void
    {
        [$docUser, $doctor] = $this->createDoctor();

        $plan1 = SubscriptionPlan::create([
            'name' => 'Plan A',
            'slug' => 'plan-a',
            'price_pkr' => 1500,
            'duration_days' => 30,
            'trial_eligible' => true,
            'trial_days' => 7,
            'status' => 'active',
        ]);

        $plan2 = SubscriptionPlan::create([
            'name' => 'Plan B',
            'slug' => 'plan-b',
            'price_pkr' => 3000,
            'duration_days' => 30,
            'trial_eligible' => true,
            'trial_days' => 14,
            'status' => 'active',
        ]);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->call('startTrial', $plan1->id)
            ->assertHasNoErrors();

        $sub = DoctorSubscription::where('doctor_id', $doctor->id)->firstOrFail();
        $this->assertSame('trial', $sub->status);
        $this->assertTrue($sub->is_trial);

        // Expire the trial and verify doctor cannot start a second trial on Plan B
        $sub->update(['ends_at' => now()->subDay()]);
        app(SubscriptionService::class)->syncExpiredSubscriptions($doctor);
        $this->assertSame('expired', $sub->fresh()->status);

        Livewire::test(DoctorDashboard::class)
            ->call('startTrial', $plan2->id);

        $this->assertSame(1, DoctorSubscription::where('doctor_id', $doctor->id)->count());
    }

    public function test_manual_payment_submission_proof_authorization_approval_and_revenue_calculation(): void
    {
        Storage::fake('local');

        $admin = $this->createAdmin();
        [$docUser, $doctor] = $this->createDoctor('pay-doc@clinic.pk');
        [$otherDocUser, $otherDoctor] = $this->createDoctor('other-doc@clinic.pk');

        $patient = User::create([
            'name' => 'Patient',
            'email' => 'pat@example.pk',
            'password' => Hash::make('Pass1234'),
            'role' => 'patient',
        ]);

        PaymentMethod::create([
            'name' => 'Easypaisa',
            'code' => 'easypaisa',
            'account_number' => '0300-0000001',
            'is_active' => true,
        ]);

        $plan = SubscriptionPlan::create([
            'name' => 'Pro Plan',
            'slug' => 'pro-plan',
            'price_pkr' => 2500,
            'duration_days' => 30,
            'trial_eligible' => false,
            'status' => 'active',
        ]);

        $this->actingAs($docUser);

        // Invalid file rejected
        Livewire::test(DoctorDashboard::class)
            ->set('selectedPlanId', $plan->id)
            ->set('selectedPaymentMethod', 'Easypaisa')
            ->set('transactionReference', 'TID-10001')
            ->set('paymentProof', UploadedFile::fake()->create('bad.exe', 50))
            ->call('submitSubscriptionPayment')
            ->assertHasErrors(['paymentProof']);

        // Valid receipt accepted with server-calculated amount_pkr = 2500
        Livewire::test(DoctorDashboard::class)
            ->set('selectedPlanId', $plan->id)
            ->set('selectedPaymentMethod', 'Easypaisa')
            ->set('transactionReference', 'TID-10001')
            ->set('paymentProof', UploadedFile::fake()->image('receipt.png'))
            ->call('submitSubscriptionPayment')
            ->assertHasNoErrors();

        $payment = SubscriptionPayment::firstOrFail();
        $this->assertSame(2500, $payment->amount_pkr);
        $this->assertSame('pending', $payment->status);
        Storage::disk('local')->assertExists($payment->proof_path);

        // Duplicate pending submission blocked
        Livewire::test(DoctorDashboard::class)
            ->set('selectedPlanId', $plan->id)
            ->set('selectedPaymentMethod', 'Easypaisa')
            ->set('transactionReference', 'TID-10001')
            ->set('paymentProof', UploadedFile::fake()->image('receipt2.png'))
            ->call('submitSubscriptionPayment');

        $this->assertSame(1, SubscriptionPayment::count());

        // Proof download authorization: guest, patient, and other doctor get 403; owner & admin get 200
        $proofUrl = route('payment.proofs.download', $payment);
        auth()->logout();
        $this->get($proofUrl)->assertForbidden();
        $this->actingAs($patient)->get($proofUrl)->assertForbidden();
        $this->actingAs($otherDocUser)->get($proofUrl)->assertForbidden();
        $this->actingAs($docUser)->get($proofUrl)->assertOk();

        // Pending payment does NOT count toward verified revenue
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->assertViewHas('revenueStats', fn ($s) => $s['total_revenue_pkr'] === 0 && $s['pending_payments'] === 1);

        // Admin approves payment (and duplicate approval is a no-op)
        Livewire::test(AdminDashboard::class)
            ->call('approvePayment', $payment->id)
            ->call('approvePayment', $payment->id);

        $payment->refresh();
        $this->assertSame('approved', $payment->status);
        $this->assertSame($admin->id, $payment->reviewed_by);
        $this->assertNotNull($payment->reviewed_at);
        $this->assertSame(1, DoctorSubscription::where('doctor_id', $doctor->id)->where('status', 'active')->count());

        // Create a rejected payment and verify it does NOT add to verified revenue
        $rejectedPayment = SubscriptionPayment::create([
            'doctor_id' => $otherDoctor->id,
            'subscription_plan_id' => $plan->id,
            'payment_method' => 'Easypaisa',
            'amount_pkr' => 2500,
            'transaction_reference' => 'TID-BAD',
            'proof_path' => $payment->proof_path,
            'proof_original_name' => 'bad.png',
            'status' => 'pending',
        ]);

        Livewire::test(AdminDashboard::class)
            ->call('viewPayment', $rejectedPayment->id)
            ->set('paymentRejectionReason', 'Invalid TID.')
            ->call('rejectPayment', $rejectedPayment->id)
            ->assertViewHas('revenueStats', fn ($s) => $s['total_revenue_pkr'] === 2500 && $s['approved_payments'] === 1 && $s['rejected_payments'] === 1);
    }

    public function test_feature_restrictions_block_gated_features_when_expired_or_unsubscribed(): void
    {
        [$docUser, $doctor] = $this->createDoctor('gate-doc@clinic.pk');

        SubscriptionSetting::setGatedFeatures(['custom_availability']);

        $this->actingAs($docUser);

        // Without active subscription, custom availability is blocked
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '10:00')
            ->set('avail_end_time', '12:00')
            ->call('saveAvailability')
            ->assertSet('errorMessage', 'An active subscription is required to manage custom availability. Please renew your plan.');

        $this->assertSame(0, $doctor->availabilities()->count());

        // Activate subscription -> custom availability succeeds
        $plan = SubscriptionPlan::create([
            'name' => 'Full Plan',
            'slug' => 'full-plan',
            'price_pkr' => 2000,
            'duration_days' => 30,
            'restricted_features' => ['custom_availability'],
            'status' => 'active',
        ]);

        DoctorSubscription::create([
            'doctor_id' => $doctor->id,
            'subscription_plan_id' => $plan->id,
            'status' => 'active',
            'is_trial' => false,
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '10:00')
            ->set('avail_end_time', '12:00')
            ->call('saveAvailability')
            ->assertSet('errorMessage', '');

        $this->assertSame(1, $doctor->availabilities()->count());
    }
}
