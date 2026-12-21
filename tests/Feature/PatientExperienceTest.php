<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorProfile;
use App\Livewire\PatientDashboard;
use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\ClinicPayment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\PatientComplaint;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PatientExperienceTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorWithBranch(): array
    {
        $docUser = User::factory()->create(['role' => 'doctor', 'email' => 'dr@example.com']);
        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'full_name' => 'Dr. Amna Tariq',
            'slug' => 'dr-amna-' . $docUser->id,
            'email' => 'dr@example.com',
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-7788',
            'city' => 'Islamabad',
            'clinic_name' => 'Capital Homeo Center',
            'clinic_address' => 'F-7 Markaz',
            'areas_of_practice' => 'Skin & Allergies',
            'consultation_fee' => 2500,
            'booking_instructions' => 'Please bring previous lab reports.',
            'application_status' => 'approved',
        ]);

        $branch = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Bahria Town Branch',
            'address' => 'Phase 4 Civic Center',
            'city' => 'Islamabad',
            'contact_number' => '03005556667',
            'is_active' => true,
        ]);

        return [$docUser, $doctor, $branch];
    }

    public function test_patient_can_book_branch_aware_appointment_and_see_branch_in_dashboard(): void
    {
        [, $doctor, $branch] = $this->createDoctorWithBranch();
        $patient = User::factory()->create(['role' => 'patient', 'name' => 'Hamza Ali', 'phone' => '03004445556']);

        $date = now()->addDays(2);
        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => $date->dayOfWeek,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'max_appointments_per_day' => 4,
            'is_active' => true,
        ]);

        $this->actingAs($patient);

        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('selected_branch_id', (string) $branch->id)
            ->set('preferred_date', $date->toDateString())
            ->set('slot_start_time', '10:00')
            ->call('submitAppointment')
            ->assertHasNoErrors()
            ->assertSet('appointmentSubmitted', true);

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'clinic_branch_id' => $branch->id,
            'user_id' => $patient->id,
            'slot_start_time' => '10:00',
        ]);

        Livewire::test(PatientDashboard::class)
            ->assertSee('Bahria Town Branch');
    }

    public function test_patient_visit_history_timeline_prescriptions_and_isolation(): void
    {
        [, $doctor, $branch] = $this->createDoctorWithBranch();
        $patientA = User::factory()->create(['role' => 'patient', 'name' => 'Patient A']);
        $patientB = User::factory()->create(['role' => 'patient', 'name' => 'Patient B']);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'clinic_branch_id' => $branch->id,
            'user_id' => $patientA->id,
            'patient_name' => 'Patient A',
            'patient_phone' => '03001111111',
            'preferred_date' => now()->subDay()->toDateString(),
            'preferred_time' => '10:00 AM',
            'status' => 'completed',
        ]);

        $consult = Consultation::create([
            'appointment_id' => $appt->id,
            'doctor_id' => $doctor->id,
            'patient_user_id' => $patientA->id,
            'patient_name' => 'Patient A',
            'consultation_date' => now()->subDay()->toDateString(),
            'presenting_complaints' => 'Seasonal allergy symptoms',
            'follow_up_date' => now()->addDays(7)->toDateString(),
            'is_shared_with_patient' => true,
            'status' => 'completed',
        ]);

        $rx = Prescription::create([
            'consultation_id' => $consult->id,
            'doctor_id' => $doctor->id,
            'patient_user_id' => $patientA->id,
            'patient_name' => 'Patient A',
            'prescription_date' => now()->subDay()->toDateString(),
            'items' => [
                ['medicine' => 'Allium Cepa', 'potency' => '30C', 'dosage' => '5 drops', 'frequency' => '3x daily', 'duration' => '7 days'],
                ['medicine' => 'Sabadilla', 'potency' => '200C', 'dosage' => '4 globules', 'frequency' => 'Bedtime', 'duration' => '5 days'],
            ],
        ]);

        ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_user_id' => $patientA->id,
            'appointment_id' => $appt->id,
            'patient_name' => 'Patient A',
            'receipt_number' => 'HC-PT-001',
            'total_fee' => 2500,
            'amount_paid' => 2500,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($patientA);

        Livewire::test(PatientDashboard::class)
            ->assertViewHas('patientVisitTimeline', function ($timeline) {
                $types = $timeline->pluck('type')->all();
                return in_array('Appointment', $types, true)
                    && in_array('Consultation', $types, true)
                    && in_array('Prescription', $types, true)
                    && in_array('Payment', $types, true);
            })
            ->set('activeTab', 'clinical')
            ->assertSee('Allium Cepa, Sabadilla')
            ->assertSee('2 medicines');

        // Patient B cannot print Patient A's prescription
        $this->actingAs($patientB)
            ->get(route('prescriptions.print', $rx))
            ->assertForbidden();
    }

    public function test_patient_complaints_idor_protection_and_admin_resolution_notification(): void
    {
        [, $doctor] = $this->createDoctorWithBranch();
        $patientA = User::factory()->create(['role' => 'patient', 'name' => 'Patient A']);
        $patientB = User::factory()->create(['role' => 'patient', 'name' => 'Patient B']);
        $admin = User::factory()->create(['role' => 'admin']);

        $apptA = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $patientA->id,
            'patient_name' => 'Patient A',
            'patient_phone' => '03001111111',
            'preferred_date' => now()->toDateString(),
            'status' => 'confirmed',
        ]);

        // Patient B cannot attach Patient A's appointment to a complaint
        $this->actingAs($patientB);
        Livewire::test(PatientDashboard::class)
            ->set('complaintAppointmentId', $apptA->id)
            ->set('complaintCategory', 'billing')
            ->set('complaintSubject', 'Unauthorized link attempt')
            ->set('complaintDescription', 'Trying to attach another patient appointment.')
            ->call('submitComplaint')
            ->assertNotFound();

        $this->assertSame(0, PatientComplaint::count());

        // Patient A submits valid complaint
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->set('complaintAppointmentId', $apptA->id)
            ->set('complaintCategory', 'appointment')
            ->set('complaintSubject', 'Waiting time was long')
            ->set('complaintDescription', 'I waited 45 minutes past my confirmed slot.')
            ->call('submitComplaint')
            ->assertHasNoErrors();

        $complaint = PatientComplaint::firstOrFail();
        $this->assertSame($patientA->id, $complaint->patient_user_id);
        $this->assertSame('open', $complaint->status);

        // Super Admin resolves complaint
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->call('resolvePatientComplaint', $complaint->id, 'resolved', 'We apologize and have notified the clinic.');

        $this->assertSame('resolved', $complaint->fresh()->status);

        // Patient A sees admin resolution in Notifications feed
        $this->actingAs($patientA);
        Livewire::test(PatientDashboard::class)
            ->set('activeTab', 'notifications')
            ->assertSee('We apologize and have notified the clinic.');
    }
}
