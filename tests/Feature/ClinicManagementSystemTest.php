<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorLogin;
use App\Livewire\PatientDashboard;
use App\Mail\ClinicalUpdateMail;
use App\Models\Appointment;
use App\Models\ClinicalAuditLog;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\SubscriptionSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ClinicManagementSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctor(string $email = 'clinic-doc@clinic.pk'): array
    {
        $user = User::create([
            'name' => 'Dr. Clinical',
            'email' => $email,
            'password' => Hash::make('Secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Clinical',
            'slug' => Doctor::generateUniqueSlug('Dr. Clinical ' . uniqid()),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-' . rand(1000, 9999),
            'city' => 'Lahore',
            'clinic_name' => 'Clinical Homeo',
            'clinic_address' => 'Gulberg, Lahore',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => 'approved',
            'nch_verification_status' => 'verified',
        ]);

        return [$user, $doctor];
    }

    public function test_doctor_can_manage_own_patients_consultations_prescriptions_and_followups(): void
    {
        Mail::fake();

        [$docUser, $doctor] = $this->createDoctor();
        [$otherDocUser, $otherDoctor] = $this->createDoctor('other-doc@clinic.pk');

        $patient = User::create([
            'name' => 'Amina Bibi',
            'email' => 'amina@example.pk',
            'phone' => '03001112233',
            'password' => Hash::make('PatientPass123'),
            'role' => 'patient',
        ]);

        $otherPatient = User::create([
            'name' => 'Other Patient',
            'email' => 'other-pat@example.pk',
            'password' => Hash::make('PatientPass123'),
            'role' => 'patient',
        ]);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => '03001112233',
            'patient_email' => $patient->email,
            'preferred_date' => now()->toDateString(),
            'status' => 'completed',
        ]);

        $followUpDate = now()->addDays(5)->toDateString();

        $this->actingAs($docUser);

        // Other doctor cannot select this doctor's patient appointment
        $this->actingAs($otherDocUser);
        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->assertNotFound();

        // Treating doctor creates consultation + prescription + follow-up appointment
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->set('presentingComplaints', 'Chronic eczema on hands')
            ->set('caseHistory', '2 years history')
            ->set('observations', 'Dry scaling')
            ->set('consultationNotes', 'Avoid harsh soaps')
            ->set('followUpDate', $followUpDate)
            ->set('followUpInstructions', 'Review after 5 days')
            ->call('saveConsultation')
            ->assertHasNoErrors();

        $consult = Consultation::firstOrFail();
        $this->assertSame($doctor->id, $consult->doctor_id);
        $this->assertSame($patient->id, $consult->patient_user_id);

        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->call('scheduleFollowUpAppointment', $consult->id)
            ->assertHasNoErrors();

        $consult->refresh();
        $this->assertNotNull($consult->follow_up_appointment_id);
        $this->assertSame('follow_up_scheduled', $consult->status);

        // Duplicate follow-up prevented
        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->call('scheduleFollowUpAppointment', $consult->id)
            ->assertSet('errorMessage', 'A follow-up appointment is already scheduled for this consultation.');

        // Issue doctor-entered prescription
        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->set('rxConsultationId', $consult->id)
            ->set('rxMedicine', 'Sulphur')
            ->set('rxPotency', '30C')
            ->set('rxDosage', '5 drops morning')
            ->call('savePrescription')
            ->assertHasNoErrors();

        $rx = Prescription::firstOrFail();
        $this->assertSame('Sulphur', $rx->items[0]['medicine']);
        $this->assertGreaterThanOrEqual(3, ClinicalAuditLog::where('doctor_id', $doctor->id)->count());

        // Email notification sent without exposing sensitive complaints or medicine name
        Mail::assertSent(ClinicalUpdateMail::class, function (ClinicalUpdateMail $mail) {
            $html = $mail->render();
            $this->assertStringNotContainsString('Chronic eczema', $html);
            $this->assertStringNotContainsString('Sulphur', $html);
            return $mail->hasTo('amina@example.pk');
        });

        // Print prescription authorization: owning doctor & owning patient allowed; other doctor, other patient, & admin blocked (403)
        $printUrl = route('prescriptions.print', $rx);
        $this->actingAs($docUser)->get($printUrl)->assertOk()->assertSee('Sulphur');
        $this->actingAs($patient)->get($printUrl)->assertOk()->assertSee('Sulphur');
        $this->actingAs($otherDocUser)->get($printUrl)->assertForbidden();
        $this->actingAs($otherPatient)->get($printUrl)->assertForbidden();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);
        $this->actingAs($admin)->get($printUrl)->assertForbidden();

        // Patient Portal displays shared consultation, prescription, and follow-up; cannot edit
        $this->actingAs($patient);
        Livewire::test(PatientDashboard::class)
            ->set('activeTab', 'clinical')
            ->assertSee('Chronic eczema on hands')
            ->assertSee('Sulphur')
            ->assertSee('Review after 5 days');
        $this->assertFalse(method_exists(PatientDashboard::class, 'saveConsultation'));
        $this->assertFalse(method_exists(PatientDashboard::class, 'savePrescription'));
    }

    public function test_subscription_feature_gating_and_admin_account_suspension(): void
    {
        [$docUser, $doctor] = $this->createDoctor('gate-clin@clinic.pk');
        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Ali',
            'patient_phone' => '03001112233',
            'preferred_date' => now()->toDateString(),
            'status' => 'confirmed',
        ]);

        SubscriptionSetting::setGatedFeatures(['clinical_records']);

        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->call('selectPatient', $appt->id)
            ->set('presentingComplaints', 'Headache')
            ->call('saveConsultation')
            ->assertSet('errorMessage', 'An active subscription is required to create or update clinical records. Please renew your plan.');

        $this->assertSame(0, Consultation::count());

        // Super Admin suspends doctor account -> doctor blocked from login & dashboard
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->call('toggleDoctorAccountSuspension', $doctor->id);

        $this->assertTrue($docUser->fresh()->is_suspended);

        $this->actingAs($docUser->fresh())
            ->get('/doctor/dashboard')
            ->assertForbidden();

        auth()->logout();
        Livewire::test(DoctorLogin::class)
            ->set('email', $docUser->email)
            ->set('password', 'Secret1234')
            ->call('login')
            ->assertSet('errorMessage', 'Your account has been suspended. Please contact HOMEOCARE support.');
    }
}
