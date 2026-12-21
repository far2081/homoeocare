<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Livewire\DoctorRegistration;
use App\Mail\AppointmentRequestedMail;
use App\Mail\DoctorApplicationStatusMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class OnboardingAndSettingsTest extends TestCase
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

    public function test_doctor_registration_with_documents_and_duplicate_nch_prevention(): void
    {
        Storage::fake('local');

        $cert = UploadedFile::fake()->create('nch-cert.pdf', 250, 'application/pdf');

        Livewire::test(DoctorRegistration::class)
            ->set('full_name', 'Dr. Amna Tariq')
            ->set('email', 'amna@clinic.pk')
            ->set('password', 'Secret1234')
            ->set('phone', '03001234567')
            ->set('qualification', 'BHMS')
            ->set('nch_registration_number', 'NCH-UNIQ-1')
            ->set('city', 'Lahore')
            ->set('clinic_name', 'Amna Homeo')
            ->set('clinic_address', 'Model Town, Lahore')
            ->set('areas_of_practice', 'Skin & Eczema')
            ->set('experience_years', 7)
            ->set('consultation_fee', 1500)
            ->set('bio', 'Classical homeopathic physician.')
            ->set('nch_certificate', $cert)
            ->call('register')
            ->assertHasNoErrors()
            ->assertSet('registered', true);

        $doctor = Doctor::where('email', 'amna@clinic.pk')->firstOrFail();
        $this->assertSame('pending', $doctor->application_status);
        $this->assertSame('pending_review', $doctor->nch_verification_status);
        $this->assertSame(7, $doctor->experience_years);
        $this->assertSame(1500, $doctor->consultation_fee);
        $this->assertSame(1, $doctor->verificationDocuments()->count());

        // Duplicate NCH registration number rejected
        Livewire::test(DoctorRegistration::class)
            ->set('full_name', 'Dr. Duplicate NCH')
            ->set('email', 'other@clinic.pk')
            ->set('password', 'Secret1234')
            ->set('phone', '03009998887')
            ->set('qualification', 'DHMS')
            ->set('nch_registration_number', 'NCH-UNIQ-1')
            ->set('city', 'Lahore')
            ->set('clinic_name', 'Other Clinic')
            ->set('clinic_address', 'Gulberg, Lahore')
            ->set('areas_of_practice', 'Allergies')
            ->call('register')
            ->assertHasErrors(['nch_registration_number']);
    }

    public function test_pending_doctor_cannot_manage_availability_or_appointments_and_onboarding_tracks_progress(): void
    {
        $user = User::create([
            'name' => 'Dr. Pending',
            'email' => 'pending@clinic.pk',
            'password' => Hash::make('Secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Pending',
            'slug' => Doctor::generateUniqueSlug('Dr. Pending'),
            'email' => 'pending@clinic.pk',
            'phone' => '03001234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-PEND-1',
            'city' => 'Karachi',
            'clinic_name' => 'Pending Clinic',
            'clinic_address' => 'Clifton, Karachi',
            'areas_of_practice' => 'Skin',
            'application_status' => 'pending',
            'nch_verification_status' => 'unverified',
        ]);

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Test Patient',
            'patient_phone' => '03001112223',
            'preferred_date' => now()->addDay()->toDateString(),
            'status' => 'requested',
        ]);

        $this->actingAs($user);

        // Pending doctor blocked from availability & appointment status changes
        Livewire::test(DoctorDashboard::class)
            ->set('avail_day_of_week', 1)
            ->set('avail_start_time', '10:00')
            ->set('avail_end_time', '12:00')
            ->call('saveAvailability')
            ->assertSet('errorMessage', 'Your directory application must be approved before configuring booking availability.')
            ->call('updateAppointmentStatus', $appt->id, 'confirmed')
            ->assertSet('errorMessage', 'Your directory application must be approved before managing patient appointments.');

        $this->assertSame(0, $doctor->availabilities()->count());
        $this->assertSame('requested', $appt->fresh()->status);

        // Approve doctor -> onboarding progress tracks steps & can be dismissed/reopened
        $doctor->update(['application_status' => 'approved']);

        Livewire::test(DoctorDashboard::class)
            ->assertViewHas('onboardingProgress', 0)
            ->call('dismissOnboarding');

        $this->assertTrue($doctor->fresh()->onboarding_dismissed);

        DoctorAvailability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => 1,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'slot_duration_minutes' => 30,
            'break_minutes' => 0,
            'is_active' => true,
        ]);

        Livewire::test(DoctorDashboard::class)
            ->call('reopenOnboarding')
            ->assertViewHas('onboardingProgress', 25);

        $this->assertFalse($doctor->fresh()->onboarding_dismissed);
    }

    public function test_admin_platform_settings_persistence_notification_toggles_and_maintenance_mode(): void
    {
        Mail::fake();

        $admin = $this->createAdmin();
        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->set('platformName', 'HOMEOCARE PK Pro')
            ->set('contactEmail', 'care@homeocare.pk')
            ->set('contactPhone', '+92 311 1234567')
            ->set('notifyNewAppointment', false)
            ->set('notifyDoctorStatus', false)
            ->set('maintenanceMode', true)
            ->call('savePlatformSettings')
            ->assertHasNoErrors();

        $this->assertSame('HOMEOCARE PK Pro', PlatformSetting::get('platform_name'));
        $this->assertSame('care@homeocare.pk', PlatformSetting::get('contact_email'));
        $this->assertFalse(PlatformSetting::isEnabled('notify_new_appointment'));

        // Admin still accesses /admin and public pages while maintenance mode is on
        $this->get('/admin')->assertOk();

        // Guest sees 503 Maintenance page on public routes, but /admin/login remains accessible
        auth()->logout();
        $this->get('/')->assertStatus(503)->assertSee('HOMEOCARE PK Pro is Under Maintenance');
        $this->get('/admin/login')->assertOk();

        // Disable maintenance mode -> public site reflects updated branding & contact details
        PlatformSetting::set('maintenance_mode', '0');
        $this->get('/')->assertOk()->assertSee('HOMEOCARE PK Pro')->assertSee('care@homeocare.pk');

        // Notification preferences respected: disabled notify_new_appointment & notify_doctor_status send 0 emails
        $docUser = User::create([
            'name' => 'Dr. Notify',
            'email' => 'notify@clinic.pk',
            'password' => Hash::make('Secret1234'),
            'role' => 'doctor',
        ]);
        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'full_name' => 'Dr. Notify',
            'slug' => Doctor::generateUniqueSlug('Dr. Notify'),
            'email' => 'notify@clinic.pk',
            'phone' => '03001234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-NOTIF-1',
            'city' => 'Lahore',
            'clinic_name' => 'Notify Clinic',
            'clinic_address' => 'Gulberg, Lahore',
            'areas_of_practice' => 'Skin',
            'application_status' => 'pending',
            'nch_verification_status' => 'unverified',
        ]);

        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)->call('approveDoctor', $doctor->id);
        Mail::assertNotSent(DoctorApplicationStatusMail::class);

        auth()->logout();
        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('patient_name', 'Ali')
            ->set('patient_phone', '03001112233')
            ->set('preferred_date', now()->addDay()->toDateString())
            ->call('submitAppointment');
        Mail::assertNotSent(AppointmentRequestedMail::class);
    }
}
