<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Livewire\PatientDashboard;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorReview;
use App\Models\ReviewReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewsAndRatingsTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorAndPatient(): array
    {
        $docUser = User::create([
            'name' => 'Dr. Review Target',
            'email' => 'doc-rev@clinic.pk',
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'full_name' => 'Dr. Review Target',
            'slug' => Doctor::generateUniqueSlug('Dr. Review Target ' . uniqid()),
            'email' => 'doc-rev@clinic.pk',
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-7001',
            'city' => 'Karachi',
            'clinic_name' => 'Karachi Homeo Care',
            'clinic_address' => 'Clifton, Karachi',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => 'approved',
            'nch_verification_status' => 'verified',
        ]);

        $patient = User::create([
            'name' => 'Zainab Tariq',
            'email' => 'zainab@example.pk',
            'phone' => '03001112233',
            'password' => Hash::make('PatientPass123'),
            'role' => 'patient',
        ]);

        return [$docUser, $doctor, $patient];
    }

    public function test_only_eligible_patient_with_completed_appointment_can_submit_one_review(): void
    {
        [$docUser, $doctor, $patientA] = $this->createDoctorAndPatient();

        $patientB = User::create([
            'name' => 'Other Patient',
            'email' => 'other@example.pk',
            'password' => Hash::make('PatientPass123'),
            'role' => 'patient',
        ]);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patientA->id,
            'patient_name' => $patientA->name,
            'patient_phone' => '03001112233',
            'preferred_date' => now()->addDay()->toDateString(),
            'status' => 'requested',
        ]);

        // Uncompleted appointment cannot be reviewed
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->call('openReviewModal', $appt->id)
            ->assertSet('reviewingAppointmentId', null);

        // Doctor confirms then marks appointment completed
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $appt->id, 'confirmed')
            ->call('updateAppointmentStatus', $appt->id, 'completed');

        $this->assertSame('completed', $appt->fresh()->status);

        // Patient B cannot review Patient A's appointment
        $this->actingAs($patientB);
        Livewire::test(PatientDashboard::class)
            ->call('openReviewModal', $appt->id)
            ->assertNotFound();

        // Patient A validates invalid rating and short comment
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->call('openReviewModal', $appt->id)
            ->set('reviewRating', 6)
            ->set('reviewComment', 'Short')
            ->call('submitReview')
            ->assertHasErrors(['reviewRating', 'reviewComment']);

        // Patient A submits valid review -> saved as pending
        Livewire::test(PatientDashboard::class)
            ->call('openReviewModal', $appt->id)
            ->set('reviewRating', 5)
            ->set('reviewTitle', 'Very attentive doctor')
            ->set('reviewComment', 'Explained the treatment clearly and took a detailed history.')
            ->call('submitReview')
            ->assertHasNoErrors();

        $this->assertSame(1, DoctorReview::where('appointment_id', $appt->id)->count());
        $review = DoctorReview::firstOrFail();
        $this->assertSame('pending', $review->status);
        $this->assertSame($doctor->id, $review->doctor_id);

        // Duplicate review prevented
        Livewire::test(PatientDashboard::class)
            ->call('openReviewModal', $appt->id)
            ->assertSet('reviewingAppointmentId', null);
    }

    public function test_only_approved_reviews_appear_publicly_and_affect_average_rating(): void
    {
        [$docUser, $doctor, $patient] = $this->createDoctorAndPatient();

        $appt1 = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => '03001112233',
            'preferred_date' => now()->subDays(2)->toDateString(),
            'status' => 'completed',
        ]);
        $appt2 = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => '03001112233',
            'preferred_date' => now()->subDay()->toDateString(),
            'status' => 'completed',
        ]);
        $appt3 = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => '03001112233',
            'preferred_date' => now()->toDateString(),
            'status' => 'completed',
        ]);

        DoctorReview::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'appointment_id' => $appt1->id,
            'rating' => 5,
            'comment' => 'Approved five star review text.',
            'status' => 'approved',
        ]);
        DoctorReview::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'appointment_id' => $appt2->id,
            'rating' => 3,
            'comment' => 'Approved three star review text.',
            'status' => 'approved',
        ]);
        DoctorReview::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'appointment_id' => $appt3->id,
            'rating' => 1,
            'comment' => 'Hidden one star review should not count.',
            'status' => 'hidden',
        ]);

        // Average of 5 and 3 = 4.0, total = 2 (hidden 1-star excluded)
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->assertViewHas('averageRating', 4.0)
            ->assertViewHas('totalReviews', 2)
            ->assertSee('Approved five star review text.')
            ->assertDontSee('Hidden one star review should not count.')
            ->assertDontSee('03001112233');
    }

    public function test_admin_moderation_and_review_reporting_security(): void
    {
        [$docUser, $doctor, $patient] = $this->createDoctorAndPatient();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => '03001112233',
            'preferred_date' => now()->subDay()->toDateString(),
            'status' => 'completed',
        ]);

        $review = DoctorReview::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'appointment_id' => $appt->id,
            'rating' => 4,
            'comment' => 'Pending review awaiting moderation.',
            'status' => 'pending',
        ]);

        // Doctors and patients cannot moderate reviews
        $this->assertFalse(method_exists(DoctorDashboard::class, 'moderateReview'));
        $this->assertFalse(method_exists(PatientDashboard::class, 'moderateReview'));

        // Admin approves review
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->call('moderateReview', $review->id, 'approved');

        $this->assertSame('approved', $review->fresh()->status);

        // Authenticated user reports review (does NOT auto-remove) & duplicate report is blocked
        $this->actingAs($patient);
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->call('openReportModal', $review->id)
            ->set('reportReason', 'Suspicious or off-topic content.')
            ->call('submitReport')
            ->assertHasNoErrors();

        $this->assertSame('approved', $review->fresh()->status);
        $this->assertSame(1, ReviewReport::where('doctor_review_id', $review->id)->count());

        // Duplicate report by same user blocked
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->call('openReportModal', $review->id)
            ->set('reportReason', 'Duplicate spam report.')
            ->call('submitReport')
            ->assertSet('reportError', 'You have already reported this review.');

        $this->assertSame(1, ReviewReport::where('doctor_review_id', $review->id)->count());

        // Admin hides review (requires reason)
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->call('viewReview', $review->id)
            ->set('moderationReason', '')
            ->call('moderateReview', $review->id, 'hidden')
            ->assertHasErrors(['moderationReason'])
            ->set('moderationReason', 'Violates community guidelines.')
            ->call('moderateReview', $review->id, 'hidden')
            ->assertHasNoErrors();

        $review->refresh();
        $this->assertSame('hidden', $review->status);
        $this->assertSame('Violates community guidelines.', $review->moderation_reason);
        $this->assertSame($admin->id, $review->moderated_by);
    }
}
