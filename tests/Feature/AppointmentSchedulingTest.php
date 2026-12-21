<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Livewire\PatientDashboard;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\User;
use App\Services\AppointmentSlotService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AppointmentSchedulingTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorWithUser(string $email = 'sched@clinic.pk'): array
    {
        $user = User::create([
            'name' => 'Dr. Schedule Pro',
            'email' => $email,
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Schedule Pro',
            'slug' => Doctor::generateUniqueSlug('Dr. Schedule Pro ' . uniqid()),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-8899',
            'city' => 'Lahore',
            'clinic_name' => 'Pro Homeo Clinic',
            'clinic_address' => 'Model Town, Lahore',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => 'approved',
            'nch_verification_status' => 'verified',
        ]);

        return [$user, $doctor];
    }

    public function test_doctor_can_configure_weekly_availability_and_reject_invalid_or_overlapping_ranges(): void
    {
        [$docUser, $doctor] = $this->createDoctorWithUser();
        $this->actingAs($docUser);

        // Invalid time range (end <= start)
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '17:00')
            ->set('avail_end_time', '16:00')
            ->call('saveAvailability')
            ->assertHasErrors(['avail_end_time']);

        // Valid Monday schedule (30 min slot, 15 min break, max 2)
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '10:00')
            ->set('avail_end_time', '12:00')
            ->set('avail_slot_duration', 30)
            ->set('avail_break_minutes', 15)
            ->set('avail_max_appointments', 2)
            ->call('saveAvailability')
            ->assertHasNoErrors();

        // Overlapping Monday schedule rejected
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '11:00')
            ->set('avail_end_time', '13:00')
            ->call('saveAvailability')
            ->assertHasErrors(['avail_start_time']);

        // Different schedule for Tuesday
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 2)
            ->set('avail_start_time', '16:00')
            ->set('avail_end_time', '18:00')
            ->set('avail_slot_duration', 60)
            ->set('avail_break_minutes', 0)
            ->call('saveAvailability')
            ->assertHasNoErrors();

        $this->assertSame(2, DoctorAvailability::where('doctor_id', $doctor->id)->count());
    }

    public function test_slot_generation_respects_duration_breaks_holidays_past_dates_and_daily_limit(): void
    {
        [$docUser, $doctor] = $this->createDoctorWithUser();
        $service = app(AppointmentSlotService::class);

        $nextMonday = Carbon::now()->next(Carbon::MONDAY);
        $nextTuesday = $nextMonday->copy()->addDay();

        // Configure Monday: 10:00 - 12:00, 30m slot + 15m break => 10:00-10:30, 10:45-11:15, 11:30-12:00 (3 slots), max 1/day
        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => Carbon::MONDAY,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 15,
            'max_appointments' => 1,
            'is_active' => true,
        ]);

        // Past date rejected
        $pastResult = $service->getSlotsForDate($doctor, Carbon::yesterday()->toDateString());
        $this->assertEmpty($pastResult['available']);
        $this->assertSame('Past dates cannot be booked.', $pastResult['unavailable_reason']);

        // Unconfigured Tuesday has no slots
        $tuesdayResult = $service->getSlotsForDate($doctor, $nextTuesday->toDateString());
        $this->assertEmpty($tuesdayResult['available']);

        // Monday generates 3 exact slots with breaks
        $mondayResult = $service->getSlotsForDate($doctor, $nextMonday->toDateString());
        $this->assertCount(3, $mondayResult['available']);
        $this->assertSame(['10:00', '10:45', '11:30'], array_column($mondayResult['available'], 'start'));

        // Book 1 appointment -> max_appointments = 1 reached, so 0 available slots left
        Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'First Patient',
            'patient_phone' => '03001112233',
            'preferred_date' => $nextMonday->toDateString(),
            'preferred_time' => '10:00 AM – 10:30 AM',
            'slot_start_time' => '10:00',
            'slot_end_time' => '10:30',
            'active_slot_key' => $doctor->id . '|' . $nextMonday->toDateString() . '|10:00',
            'status' => 'requested',
        ]);

        $afterLimit = $service->getSlotsForDate($doctor, $nextMonday->toDateString());
        $this->assertEmpty($afterLimit['available']);
        $this->assertStringContainsString('Maximum daily appointments', $afterLimit['unavailable_reason']);

        // Holiday / unavailable date blocks slots
        $this->actingAs($docUser);
        $nextNextMonday = $nextMonday->copy()->addWeek();
        Livewire::test(DoctorDashboard::class)
            ->set('unavailable_date', $nextNextMonday->toDateString())
            ->set('unavailable_reason', 'Eid Holiday')
            ->call('addUnavailability')
            ->assertHasNoErrors();

        $holidayResult = $service->getSlotsForDate($doctor, $nextNextMonday->toDateString());
        $this->assertEmpty($holidayResult['available']);
        $this->assertSame('Eid Holiday', $holidayResult['unavailable_reason']);
    }

    public function test_double_booking_is_prevented_and_cancellation_releases_slot(): void
    {
        Mail::fake();

        [$docUser, $doctor] = $this->createDoctorWithUser();
        $nextMonday = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => Carbon::MONDAY,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'is_active' => true,
        ]);

        $patient = User::create([
            'name' => 'Registered Patient',
            'email' => 'pat@example.pk',
            'phone' => '03009998877',
            'password' => Hash::make('Pass1234'),
            'role' => 'patient',
        ]);

        // 1. Registered patient books 10:00
        $this->actingAs($patient);
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('preferred_date', $nextMonday)
            ->set('slot_start_time', '10:00')
            ->call('submitAppointment')
            ->assertHasNoErrors()
            ->assertSet('appointmentSubmitted', true);

        auth()->logout();

        // 2. Guest attempts to book the same 10:00 slot -> blocked with clear error
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('preferred_date', $nextMonday)
            ->set('slot_start_time', '10:00')
            ->set('patient_name', 'Guest Patient')
            ->set('patient_phone', '03211234567')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', false);

        $this->assertSame(1, Appointment::where('doctor_id', $doctor->id)->count());

        // 3. Database unique constraint also rejects concurrent duplicate active_slot_key
        $this->expectException(QueryException::class);
        Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Race Condition',
            'patient_phone' => '03001110000',
            'preferred_date' => $nextMonday,
            'slot_start_time' => '10:00',
            'active_slot_key' => $doctor->id . '|' . $nextMonday . '|10:00',
            'status' => 'requested',
        ]);
    }

    public function test_cancellation_frees_slot_and_doctor_and_admin_can_view_schedules(): void
    {
        Mail::fake();

        [$docUser, $doctor] = $this->createDoctorWithUser();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $patient = User::create([
            'name' => 'Sana Khan',
            'email' => 'sana@example.pk',
            'phone' => '03005556677',
            'password' => Hash::make('Pass1234'),
            'role' => 'patient',
        ]);

        $this->actingAs($patient);
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('preferred_date', $tomorrow)
            ->set('slot_start_time', '16:00')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', true);

        $appt = Appointment::firstOrFail();

        // Patient cancels -> slot freed (active_slot_key becomes null)
        Livewire::test(PatientDashboard::class)
            ->call('cancelAppointment', $appt->id);

        $this->assertNull($appt->fresh()->active_slot_key);
        $this->assertSame('cancelled', $appt->fresh()->status);

        // Guest can now book 16:00 again
        auth()->logout();
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('preferred_date', $tomorrow)
            ->set('slot_start_time', '16:00')
            ->set('patient_name', 'New Guest')
            ->set('patient_phone', '03331112233')
            ->call('submitAppointment')
            ->assertSet('appointmentSubmitted', true);

        // Doctor sees appointment in schedule views
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->set('scheduleView', 'upcoming')
            ->assertSee('New Guest');

        // Admin can search & filter appointments
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->set('activeTab', 'appointments')
            ->set('appointmentSearch', 'New Guest')
            ->assertSee('New Guest')
            ->assertSee('Dr. Schedule Pro');
    }
}
