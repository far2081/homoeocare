<?php

namespace Tests\Feature;

use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\ClinicStaff;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\User;
use App\Services\AppointmentSlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BranchSchedulingTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctor(string $email = 'dr@example.com'): array
    {
        $user = User::factory()->create(['role' => 'doctor', 'email' => $email]);
        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Branch Sched',
            'slug' => 'dr-branch-' . $user->id,
            'email' => $email,
            'phone' => '03001112223',
            'qualification' => 'DHMS',
            'nch_registration_number' => 'NCH-BS-' . $user->id,
            'city' => 'Lahore',
            'clinic_name' => 'Main Clinic',
            'clinic_address' => 'Gulberg',
            'areas_of_practice' => 'General',
            'application_status' => 'approved',
        ]);

        return [$user, $doctor];
    }

    public function test_two_branches_generate_independent_slots_durations_breaks_and_working_days(): void
    {
        [, $doctor] = $this->createDoctor();

        // Next Monday
        $monday = Carbon::now()->next(Carbon::MONDAY);
        $tuesday = $monday->copy()->addDay();

        // Primary schedule: evening 16:00-18:00 (should NOT be used when a branch is selected)
        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => $monday->dayOfWeek,
            'start_time' => '16:00',
            'end_time' => '18:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'is_active' => true,
        ]);

        // Branch A: Monday only, 09:00-12:00, break 10:00-11:00, 30-min slots
        $branchA = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Morning Branch',
            'address' => 'Street 1',
            'city' => 'Lahore',
            'contact_number' => '03001111111',
            'working_days' => ['Monday'],
            'opening_time' => '09:00',
            'closing_time' => '12:00',
            'break_start' => '10:00',
            'break_end' => '11:00',
            'slot_duration_minutes' => 30,
            'is_active' => true,
        ]);

        // Branch B: Tuesday only, 14:00-16:00, 60-min slots
        $branchB = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'Afternoon Branch',
            'address' => 'Street 2',
            'city' => 'Lahore',
            'contact_number' => '03002222222',
            'working_days' => ['Tuesday'],
            'opening_time' => '14:00',
            'closing_time' => '16:00',
            'slot_duration_minutes' => 60,
            'is_active' => true,
        ]);

        $service = app(AppointmentSlotService::class);

        // Branch A on Monday: 09:00, 09:30, 11:00, 11:30 (break 10:00-11:00 excluded; primary 16:00 not used)
        $resA = $service->getSlotsForDate($doctor, $monday->toDateString(), $branchA);
        $startsA = array_column($resA['available'], 'start');
        $this->assertSame(['09:00', '09:30', '11:00', '11:30'], $startsA);

        // Branch A closed on Tuesday
        $resAClosed = $service->getSlotsForDate($doctor, $tuesday->toDateString(), $branchA);
        $this->assertEmpty($resAClosed['available']);
        $this->assertStringContainsString('closed on Tuesdays', $resAClosed['unavailable_reason']);

        // Branch B on Tuesday: 14:00, 15:00 (60-min slots)
        $resB = $service->getSlotsForDate($doctor, $tuesday->toDateString(), $branchB);
        $startsB = array_column($resB['available'], 'start');
        $this->assertSame(['14:00', '15:00'], $startsB);

        // No branch selected on Monday -> uses primary DoctorAvailability (16:00-18:00)
        $resPrimary = $service->getSlotsForDate($doctor, $monday->toDateString(), null);
        $startsPrimary = array_column($resPrimary['available'], 'start');
        $this->assertSame(['16:00', '16:30', '17:00', '17:30'], $startsPrimary);
    }

    public function test_branch_daily_limit_inactive_and_unauthorized_branches_are_enforced(): void
    {
        [, $doctorA] = $this->createDoctor('dra@example.com');
        [, $doctorB] = $this->createDoctor('drb@example.com');
        $patient = User::factory()->create(['role' => 'patient', 'phone' => '03004445556']);

        $monday = Carbon::now()->next(Carbon::MONDAY);

        $limitedBranch = ClinicBranch::create([
            'doctor_id' => $doctorA->id,
            'name' => 'Limited Branch',
            'address' => 'Street 3',
            'city' => 'Lahore',
            'contact_number' => '03003333333',
            'working_days' => ['Monday'],
            'opening_time' => '09:00',
            'closing_time' => '11:00',
            'slot_duration_minutes' => 30,
            'max_daily_appointments' => 1,
            'is_active' => true,
        ]);

        $inactiveBranch = ClinicBranch::create([
            'doctor_id' => $doctorA->id,
            'name' => 'Inactive Branch',
            'address' => 'Street 4',
            'city' => 'Lahore',
            'contact_number' => '03004444444',
            'working_days' => ['Monday'],
            'opening_time' => '09:00',
            'closing_time' => '11:00',
            'slot_duration_minutes' => 30,
            'is_active' => false,
        ]);

        $otherDocBranch = ClinicBranch::create([
            'doctor_id' => $doctorB->id,
            'name' => 'Other Doctor Branch',
            'address' => 'Street 5',
            'city' => 'Lahore',
            'contact_number' => '03005555555',
            'working_days' => ['Monday'],
            'opening_time' => '09:00',
            'closing_time' => '11:00',
            'slot_duration_minutes' => 30,
            'is_active' => true,
        ]);

        $this->actingAs($patient);

        // First booking succeeds on limitedBranch
        Livewire::test(DoctorProfile::class, ['slug' => $doctorA->slug])
            ->set('selected_branch_id', (string) $limitedBranch->id)
            ->set('preferred_date', $monday->toDateString())
            ->set('slot_start_time', '09:00')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', true);

        // Second booking on same branch fails because max_daily_appointments = 1 is reached
        Livewire::test(DoctorProfile::class, ['slug' => $doctorA->slug])
            ->set('selected_branch_id', (string) $limitedBranch->id)
            ->set('preferred_date', $monday->toDateString())
            ->set('slot_start_time', '09:30')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', false);

        // Inactive branch rejected
        Livewire::test(DoctorProfile::class, ['slug' => $doctorA->slug])
            ->set('selected_branch_id', (string) $inactiveBranch->id)
            ->set('preferred_date', $monday->toDateString())
            ->set('slot_start_time', '10:00')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', false);

        // Other doctor's branch rejected
        Livewire::test(DoctorProfile::class, ['slug' => $doctorA->slug])
            ->set('selected_branch_id', (string) $otherDocBranch->id)
            ->set('preferred_date', $monday->toDateString())
            ->set('slot_start_time', '10:00')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', false);

        $this->assertSame(1, Appointment::where('doctor_id', $doctorA->id)->count());
    }

    public function test_followup_and_walkin_bookings_respect_branch_schedule_and_prevent_conflicts(): void
    {
        [$docUser, $doctor] = $this->createDoctor();
        $monday = Carbon::now()->next(Carbon::MONDAY);

        $branch = ClinicBranch::create([
            'doctor_id' => $doctor->id,
            'name' => 'DHA Branch',
            'address' => 'Phase 6',
            'city' => 'Lahore',
            'contact_number' => '03006666666',
            'working_days' => ['Monday'],
            'opening_time' => '10:00',
            'closing_time' => '12:00',
            'slot_duration_minutes' => 30,
            'is_active' => true,
        ]);

        // Walk-in booking via DoctorDashboard for 10:00 succeeds, 15:00 (outside branch hours) fails
        $this->actingAs($docUser);

        Livewire::test(DoctorDashboard::class)
            ->set('staffBookBranchId', (string) $branch->id)
            ->set('staffBookPatientName', 'Walkin Outside Hours')
            ->set('staffBookPatientPhone', '03001112223')
            ->set('staffBookDate', $monday->toDateString())
            ->set('staffBookSlotStart', '15:00')
            ->call('createStaffBooking');

        $this->assertSame(0, Appointment::count());

        Livewire::test(DoctorDashboard::class)
            ->set('staffBookBranchId', (string) $branch->id)
            ->set('staffBookPatientName', 'Walkin Valid')
            ->set('staffBookPatientPhone', '03001112223')
            ->set('staffBookDate', $monday->toDateString())
            ->set('staffBookSlotStart', '10:00')
            ->call('createStaffBooking')
            ->assertHasNoErrors();

        $walkin = Appointment::firstOrFail();
        $this->assertSame($branch->id, $walkin->clinic_branch_id);

        // Follow-up booking from consultation at same branch picks next available branch slot (10:30)
        $consult = Consultation::create([
            'appointment_id' => $walkin->id,
            'doctor_id' => $doctor->id,
            'patient_name' => 'Walkin Valid',
            'consultation_date' => now()->toDateString(),
            'presenting_complaints' => 'Checkup',
            'follow_up_date' => $monday->toDateString(),
            'status' => 'completed',
        ]);

        Livewire::test(DoctorDashboard::class)
            ->call('scheduleFollowUpAppointment', $consult->id);

        $followUp = $consult->fresh()->followUpAppointment;
        $this->assertNotNull($followUp);
        $this->assertSame($branch->id, $followUp->clinic_branch_id);
        $this->assertSame('10:30', $followUp->slot_start_time);
    }
}
