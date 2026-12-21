<?php

namespace Tests\Feature;

use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorLogin;
use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\ClinicPayment;
use App\Models\ClinicStaff;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\Prescription;
use App\Models\SubscriptionSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class DoctorPracticeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctor(string $email = 'doc1@example.com', string $name = 'Dr. Practice'): array
    {
        $user = User::factory()->create([
            'name' => $name,
            'email' => $email,
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => $name,
            'slug' => Str::slug($name) . '-' . $user->id,
            'email' => $email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-' . $user->id,
            'city' => 'Lahore',
            'clinic_name' => 'Main Clinic',
            'clinic_address' => 'Gulberg III',
            'areas_of_practice' => 'Constitutional Homeopathy',
            'consultation_fee' => 2000,
            'application_status' => 'approved',
        ]);

        return [$user, $doctor];
    }

    public function test_doctor_can_create_update_and_toggle_clinic_branches_and_cross_doctor_is_blocked(): void
    {
        [$docUserA, $doctorA] = $this->createDoctor('doca@example.com', 'Dr. A');
        [$docUserB, $doctorB] = $this->createDoctor('docb@example.com', 'Dr. B');

        $this->actingAs($docUserA);

        Livewire::test(DoctorDashboard::class)
            ->set('branchName', 'DHA Phase 5 Branch')
            ->set('branchAddress', 'Sector Z, DHA')
            ->set('branchCity', 'Lahore')
            ->set('branchContact', '03009998877')
            ->set('branchWorkingDays', ['Monday', 'Wednesday', 'Friday'])
            ->set('branchOpeningTime', '10:00')
            ->set('branchClosingTime', '18:00')
            ->call('saveBranch')
            ->assertHasNoErrors();

        $branch = ClinicBranch::firstOrFail();
        $this->assertSame($doctorA->id, $branch->doctor_id);
        $this->assertTrue($branch->is_active);

        Livewire::test(DoctorDashboard::class)
            ->call('toggleBranchStatus', $branch->id);
        $this->assertFalse($branch->fresh()->is_active);

        // Doctor B cannot edit or toggle Doctor A's branch
        $this->actingAs($docUserB);
        Livewire::test(DoctorDashboard::class)
            ->call('editBranch', $branch->id)
            ->assertNotFound();

        Livewire::test(DoctorDashboard::class)
            ->call('toggleBranchStatus', $branch->id)
            ->assertNotFound();
    }

    public function test_staff_account_creation_suspension_and_role_permissions(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        $this->actingAs($docUser);

        // Create Receptionist without payment permission
        Livewire::test(DoctorDashboard::class)
            ->set('staffName', 'Sara Reception')
            ->set('staffEmail', 'sara@clinic.pk')
            ->set('staffPassword', 'secret1234')
            ->set('staffRole', 'receptionist')
            ->set('staffPermissions', ['view_schedule', 'create_booking', 'checkin_patient', 'view_contacts'])
            ->call('saveStaff')
            ->assertHasNoErrors();

        $staff = ClinicStaff::with('user')->firstOrFail();
        $this->assertSame($doctor->id, $staff->doctor_id);
        $this->assertSame('staff', $staff->user->role);

        // Receptionist can access doctor.dashboard
        $this->actingAs($staff->user)
            ->get(route('doctor.dashboard'))
            ->assertOk();

        // Receptionist CANNOT record payment when not enabled, nor save consultations/prescriptions
        Livewire::test(DoctorDashboard::class)
            ->set('payPatientName', 'Walk-in')
            ->set('payTotalFee', '1500')
            ->set('payAmountPaid', '1500')
            ->set('payMethod', 'Cash')
            ->set('payDate', now()->toDateString())
            ->call('recordClinicPayment')
            ->assertForbidden();

        Livewire::test(DoctorDashboard::class)
            ->call('saveConsultation')
            ->assertForbidden();

        Livewire::test(DoctorDashboard::class)
            ->call('savePrescription')
            ->assertForbidden();

        // Receptionist CANNOT access admin dashboard
        $this->actingAs($staff->user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        // Doctor suspends staff -> immediate 403 and login blocked
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->call('toggleStaffStatus', $staff->id);

        $this->assertFalse($staff->fresh()->is_active);
        $this->assertTrue($staff->user->fresh()->is_suspended);

        $this->actingAs($staff->user->fresh())
            ->get(route('doctor.dashboard'))
            ->assertForbidden();

        Livewire::test(DoctorLogin::class)
            ->set('email', 'sara@clinic.pk')
            ->set('password', 'secret1234')
            ->call('login')
            ->assertNoRedirect();
    }

    public function test_receptionist_booking_respects_slot_service_and_prevents_double_booking(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        $branch = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Clifton Branch',
            'address' => 'Block 4',
            'city' => 'Karachi',
            'contact_number' => '03001112222',
            'is_active' => true,
        ]);

        $targetDate = now()->addDays(2);
        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => $targetDate->dayOfWeek,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'max_appointments_per_day' => 4,
            'is_active' => true,
        ]);

        $staffUser = User::factory()->create(['role' => 'staff', 'email' => 'rec@clinic.pk']);
        ClinicStaff::create([
            'doctor_id' => $doctor->id,
            'user_id' => $staffUser->id,
            'clinic_branch_id' => $branch->id,
            'staff_role' => 'receptionist',
            'permissions' => ['view_schedule', 'create_booking', 'checkin_patient'],
            'is_active' => true,
        ]);

        $this->actingAs($staffUser);

        Livewire::test(DoctorDashboard::class)
            ->set('staffBookPatientName', 'Bilal Ahmed')
            ->set('staffBookPatientPhone', '03007778889')
            ->set('staffBookDate', $targetDate->toDateString())
            ->set('staffBookSlotStart', '09:00')
            ->call('createStaffBooking')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'clinic_branch_id' => $branch->id,
            'patient_name' => 'Bilal Ahmed',
            'slot_start_time' => '09:00',
            'status' => 'confirmed',
        ]);

        // Second booking for same slot must be blocked
        Livewire::test(DoctorDashboard::class)
            ->set('staffBookPatientName', 'Second Patient')
            ->set('staffBookPatientPhone', '03005556667')
            ->set('staffBookDate', $targetDate->toDateString())
            ->set('staffBookSlotStart', '09:00')
            ->call('createStaffBooking');

        $this->assertSame(1, Appointment::where('doctor_id', $doctor->id)->count());
    }

    public function test_daily_practice_dashboard_calculations_branch_filter_and_checkin(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        $branch = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Model Town Branch',
            'address' => 'Link Road',
            'city' => 'Lahore',
            'contact_number' => '03001231231',
            'is_active' => true,
        ]);

        $today = now()->toDateString();

        $waitingAppt = Appointment::create([
            'doctor_id' => $doctor->id,
            'clinic_branch_id' => $branch->id,
            'patient_name' => 'Waiting Patient',
            'patient_phone' => '03001111111',
            'preferred_date' => $today,
            'preferred_time' => '10:00 AM',
            'status' => 'confirmed',
        ]);

        Appointment::create([
            'doctor_id' => $doctor->id,
            'clinic_branch_id' => $branch->id,
            'patient_name' => 'Completed Patient',
            'patient_phone' => '03002222222',
            'preferred_date' => $today,
            'preferred_time' => '11:00 AM',
            'status' => 'completed',
            'checked_in_at' => now(),
        ]);

        ClinicPayment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Completed Patient',
            'receipt_number' => 'HC-DLY-001',
            'total_fee' => 2000,
            'amount_paid' => 2000,
            'remaining_balance' => 0,
            'status' => 'paid',
            'payment_method' => 'Cash',
            'payment_date' => $today,
        ]);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('dailyDateFilter', $today)
            ->set('dailyBranchFilter', (string) $branch->id)
            ->assertViewHas('dailyStats', function (array $stats) {
                return $stats['todays_appointments'] === 2
                    && $stats['waiting_patients'] === 1
                    && $stats['completed_consultations'] === 1
                    && (float) $stats['todays_collections'] === 2000.0;
            })
            ->call('checkInAppointment', $waitingAppt->id);

        $this->assertNotNull($waitingAppt->fresh()->checked_in_at);
    }

    public function test_multiple_medicines_in_one_prescription_edit_print_and_legacy_compatibility(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Zainab Bibi',
            'patient_phone' => '03003334445',
            'preferred_date' => now()->toDateString(),
            'status' => 'confirmed',
        ]);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('selectedPatientAppointmentId', $appt->id)
            ->set('rxItems', [
                [
                    'medicine' => 'Arsenicum Album',
                    'potency' => '30C',
                    'dosage' => '5 drops',
                    'frequency' => '3x daily',
                    'duration' => '10 days',
                    'instructions' => 'Before meals',
                ],
                [
                    'medicine' => 'Nux Vomica',
                    'potency' => '200C',
                    'dosage' => '4 globules',
                    'frequency' => 'Bedtime',
                    'duration' => '7 days',
                    'instructions' => 'Avoid coffee',
                ],
            ])
            ->set('rxNotes', 'Drink plenty of water.')
            ->call('savePrescription')
            ->assertHasNoErrors();

        $rx = Prescription::firstOrFail();
        $this->assertCount(2, $rx->items);
        $this->assertSame('Arsenicum Album', $rx->items[0]['medicine']);
        $this->assertSame('Nux Vomica', $rx->items[1]['medicine']);

        // Edit prescription
        Livewire::test(DoctorDashboard::class)
            ->call('editPrescription', $rx->id)
            ->set('rxItems.0.duration', '14 days')
            ->call('savePrescription')
            ->assertHasNoErrors();

        $this->assertSame('14 days', $rx->fresh()->items[0]['duration']);

        // Print view renders both medicines
        $this->actingAs($docUser)
            ->get(route('prescriptions.print', $rx))
            ->assertOk()
            ->assertSee('Arsenicum Album')
            ->assertSee('Nux Vomica')
            ->assertSee('14 days');

        // Backward-compatible legacy single-item prescription properties still work
        Livewire::test(DoctorDashboard::class)
            ->set('selectedPatientAppointmentId', $appt->id)
            ->set('rxMedicine', 'Pulsatilla')
            ->set('rxPotency', '30C')
            ->set('rxDosage', '3 drops')
            ->call('savePrescription')
            ->assertHasNoErrors();

        $this->assertSame(2, Prescription::count());
    }

    public function test_subscription_feature_gating_and_clinic_settings(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        SubscriptionSetting::setGatedFeatures(['multi_branch', 'clinic_staff']);

        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('branchName', 'Blocked Branch')
            ->set('branchAddress', 'Some Street')
            ->set('branchCity', 'Lahore')
            ->set('branchContact', '03001112223')
            ->call('saveBranch');

        $this->assertSame(0, ClinicBranch::count());

        Livewire::test(DoctorDashboard::class)
            ->set('staffName', 'Blocked Staff')
            ->set('staffEmail', 'blocked@clinic.pk')
            ->set('staffPassword', 'secret1234')
            ->call('saveStaff');

        $this->assertSame(0, ClinicStaff::count());

        // Clinic settings update works
        Livewire::test(DoctorDashboard::class)
            ->set('clinicSlotDuration', 45)
            ->set('clinicMaxDaily', '20')
            ->set('clinicBookingInstructions', 'Arrive 15 minutes early.')
            ->call('saveClinicSettings')
            ->assertHasNoErrors();

        $doctor->refresh();
        $this->assertSame(45, $doctor->default_slot_duration);
        $this->assertSame(20, $doctor->max_daily_appointments);
        $this->assertSame('Arrive 15 minutes early.', $doctor->booking_instructions);
    }
}
