<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorProfile;
use App\Mail\AppointmentRequestedMail;
use App\Mail\AppointmentStatusMail;
use App\Mail\DoctorApplicationStatusMail;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class EmailNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctor(string $status = 'approved', string $email = 'dr.ali@clinic.pk'): array
    {
        $user = User::create([
            'name' => 'Dr. Ali Raza',
            'email' => $email,
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Ali Raza',
            'slug' => Doctor::generateUniqueSlug('Dr. Ali Raza ' . uniqid()),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-7788',
            'city' => 'Lahore',
            'clinic_name' => 'Raza Homeo Clinic',
            'clinic_address' => 'Gulberg III, Lahore',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => $status,
            'nch_verification_status' => 'unverified',
        ]);

        return [$user, $doctor];
    }

    public function test_new_appointment_request_notifies_doctor_without_exposing_sensitive_patient_contact(): void
    {
        Mail::fake();

        [$user, $doctor] = $this->createDoctor('approved');

        Livewire::test(DoctorProfile::class, ['slug' => $doctor->slug])
            ->set('patient_name', 'Hassan Tariq')
            ->set('patient_phone', '03219998887')
            ->set('patient_email', 'hassan@example.pk')
            ->set('preferred_date', now()->addDays(2)->format('Y-m-d'))
            ->set('notes', 'Sensitive medical history')
            ->call('submitAppointment')
            ->assertHasNoErrors();

        Mail::assertSent(AppointmentRequestedMail::class, function (AppointmentRequestedMail $mail) use ($doctor) {
            $html = $mail->render();
            $this->assertStringContainsString('Hassan Tariq', $html);
            $this->assertStringNotContainsString('03219998887', $html);
            $this->assertStringNotContainsString('hassan@example.pk', $html);
            $this->assertStringNotContainsString('Sensitive medical history', $html);

            return $mail->hasTo($doctor->email);
        });
    }

    public function test_appointment_confirmation_and_cancellation_notify_patient_without_duplicates(): void
    {
        Mail::fake();

        [$user, $doctor] = $this->createDoctor('approved');

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Ayesha Noor',
            'patient_phone' => '03005554443',
            'patient_email' => 'ayesha@example.pk',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'status' => 'requested',
        ]);

        $this->actingAs($user);

        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $appt->id, 'confirmed')
            ->call('updateAppointmentStatus', $appt->id, 'confirmed'); // duplicate click

        Mail::assertSent(AppointmentStatusMail::class, 1);
        Mail::assertSent(AppointmentStatusMail::class, function (AppointmentStatusMail $mail) {
            return $mail->hasTo('ayesha@example.pk') && $mail->appointment->status === 'confirmed';
        });

        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $appt->id, 'cancelled')
            ->call('updateAppointmentStatus', $appt->id, 'cancelled'); // duplicate click

        Mail::assertSent(AppointmentStatusMail::class, 2);
    }

    public function test_missing_patient_email_is_handled_gracefully(): void
    {
        Mail::fake();

        [$user, $doctor] = $this->createDoctor('approved');

        $appt = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_name' => 'Walk-in Patient',
            'patient_phone' => '03001112233',
            'patient_email' => null,
            'preferred_date' => now()->addDays(1)->format('Y-m-d'),
            'status' => 'requested',
        ]);

        $this->actingAs($user);

        Livewire::test(DoctorDashboard::class)
            ->call('updateAppointmentStatus', $appt->id, 'confirmed')
            ->assertHasNoErrors();

        $this->assertSame('confirmed', $appt->fresh()->status);
        Mail::assertNothingSent();
    }

    public function test_admin_approval_and_rejection_notify_doctor_without_duplicates(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('StrongPass123'),
            'role' => 'admin',
        ]);

        [$docUser1, $pendingDoctor] = $this->createDoctor('pending', 'pending1@clinic.pk');
        [$docUser2, $pendingDoctor2] = $this->createDoctor('pending', 'pending2@clinic.pk');

        $this->actingAs($admin);

        Livewire::test(AdminDashboard::class)
            ->call('approveDoctor', $pendingDoctor->id)
            ->call('approveDoctor', $pendingDoctor->id) // duplicate
            ->call('rejectDoctor', $pendingDoctor2->id)
            ->call('rejectDoctor', $pendingDoctor2->id); // duplicate

        Mail::assertSent(DoctorApplicationStatusMail::class, 2);
        Mail::assertSent(DoctorApplicationStatusMail::class, function (DoctorApplicationStatusMail $mail) {
            return $mail->hasTo('pending1@clinic.pk') && $mail->doctor->application_status === 'approved';
        });
        Mail::assertSent(DoctorApplicationStatusMail::class, function (DoctorApplicationStatusMail $mail) {
            return $mail->hasTo('pending2@clinic.pk') && $mail->doctor->application_status === 'rejected';
        });
    }
}
