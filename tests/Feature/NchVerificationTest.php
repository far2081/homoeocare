<?php

namespace Tests\Feature;

use App\Livewire\AdminDashboard;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorDirectory;
use App\Mail\NchVerificationStatusMail;
use App\Models\Doctor;
use App\Models\DoctorVerificationDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class NchVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorWithUser(string $email = 'doc@clinic.pk', string $appStatus = 'approved', string $nchStatus = 'unverified'): array
    {
        $user = User::create([
            'name' => 'Dr. Verification Test',
            'email' => $email,
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'full_name' => 'Dr. Verification Test',
            'slug' => Doctor::generateUniqueSlug('Dr. Verification Test ' . uniqid()),
            'email' => $email,
            'phone' => '+92 300 1234567',
            'qualification' => 'BHMS',
            'nch_registration_number' => 'NCH-1001',
            'city' => 'Lahore',
            'clinic_name' => 'Test Homeo Clinic',
            'clinic_address' => 'Gulberg III, Lahore',
            'areas_of_practice' => 'Skin & Eczema',
            'application_status' => $appStatus,
            'nch_verification_status' => $nchStatus,
        ]);

        return [$user, $doctor];
    }

    public function test_doctor_can_submit_valid_nch_documents_and_invalid_files_are_rejected(): void
    {
        Storage::fake('local');
        Mail::fake();

        [$user, $doctor] = $this->createDoctorWithUser();
        $this->actingAs($user);

        // Invalid executable/text file rejected
        $badFile = UploadedFile::fake()->create('malware.php', 100, 'application/x-php');

        Livewire::test(DoctorDashboard::class)
            ->set('nch_registration_number', 'NCH-5566')
            ->set('nch_certificate', $badFile)
            ->call('submitVerification')
            ->assertHasErrors(['nch_certificate']);

        // Valid PDF + PNG accepted
        $cert = UploadedFile::fake()->create('nch-cert.pdf', 500, 'application/pdf');
        $qual = UploadedFile::fake()->image('degree.png');

        Livewire::test(DoctorDashboard::class)
            ->set('nch_registration_number', 'NCH-5566')
            ->set('nch_certificate', $cert)
            ->set('qualification_certificate', $qual)
            ->call('submitVerification')
            ->assertHasNoErrors();

        $doctor->refresh();
        $this->assertSame('pending_review', $doctor->nch_verification_status);
        $this->assertSame('NCH-5566', $doctor->nch_registration_number);
        $this->assertNotNull($doctor->nch_submitted_at);
        $this->assertSame(2, $doctor->verificationDocuments()->count());

        $doc = $doctor->verificationDocuments()->first();
        Storage::disk('local')->assertExists($doc->stored_path);
        $this->assertStringNotContainsString('nch-cert.pdf', $doc->stored_path);

        Mail::assertSent(NchVerificationStatusMail::class, fn ($mail) => $mail->hasTo($doctor->email));
    }

    public function test_only_owner_doctor_and_admin_can_download_verification_documents(): void
    {
        Storage::fake('local');

        [$ownerUser, $ownerDoctor] = $this->createDoctorWithUser('owner@clinic.pk');
        [$otherUser, $otherDoctor] = $this->createDoctorWithUser('other@clinic.pk');

        $patient = User::create([
            'name' => 'Patient',
            'email' => 'patient@example.pk',
            'password' => Hash::make('secret1234'),
            'role' => 'patient',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('StrongPass123'),
            'role' => 'admin',
        ]);

        $path = UploadedFile::fake()->create('cert.pdf', 200, 'application/pdf')
            ->storeAs('nch-documents/' . $ownerDoctor->id, 'safe-uuid.pdf', 'local');

        $document = DoctorVerificationDocument::create([
            'doctor_id' => $ownerDoctor->id,
            'document_type' => 'nch_certificate',
            'stored_path' => $path,
            'original_name' => 'cert.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 200,
        ]);

        $url = route('verification.documents.download', $document);

        // Guest blocked (403)
        $this->get($url)->assertForbidden();

        // Patient blocked (403)
        $this->actingAs($patient)->get($url)->assertForbidden();

        // Another doctor blocked (403)
        $this->actingAs($otherUser)->get($url)->assertForbidden();

        // Owner doctor allowed (200)
        $this->actingAs($ownerUser)->get($url)->assertOk();

        // Admin allowed (200)
        $this->actingAs($admin)->get($url)->assertOk();
    }

    public function test_admin_verification_workflow_requires_reason_on_reject_or_more_info_and_supports_resubmission(): void
    {
        Storage::fake('local');
        Mail::fake();

        [$docUser, $doctor] = $this->createDoctorWithUser('verify@clinic.pk', 'approved', 'pending_review');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@homeocare.pk',
            'password' => Hash::make('StrongPass123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        // Reject without reason fails validation
        Livewire::test(AdminDashboard::class)
            ->call('viewDoctor', $doctor->id)
            ->set('verificationReason', '')
            ->call('reviewNchVerification', $doctor->id, 'rejected')
            ->assertHasErrors(['verificationReason']);

        // Request more info with reason succeeds and emails doctor
        Livewire::test(AdminDashboard::class)
            ->call('viewDoctor', $doctor->id)
            ->set('verificationReason', 'Please upload a clearer scan of your NCH certificate.')
            ->call('reviewNchVerification', $doctor->id, 'more_info_required')
            ->assertHasNoErrors();

        $doctor->refresh();
        $this->assertSame('more_info_required', $doctor->nch_verification_status);
        $this->assertSame('Please upload a clearer scan of your NCH certificate.', $doctor->nch_review_reason);
        $this->assertNotNull($doctor->nch_reviewed_at);

        // Doctor cannot verify themselves
        $this->assertFalse(method_exists(DoctorDashboard::class, 'reviewNchVerification'));

        // Doctor sees feedback and resubmits
        $this->actingAs($docUser);
        Livewire::test(DoctorDashboard::class)
            ->set('activeTab', 'verification')
            ->assertSee('Please upload a clearer scan of your NCH certificate.')
            ->set('nch_certificate', UploadedFile::fake()->create('clear-cert.pdf', 300, 'application/pdf'))
            ->call('submitVerification')
            ->assertHasNoErrors();

        $this->assertSame('pending_review', $doctor->fresh()->nch_verification_status);

        // Admin approves verification (and duplicate click does not resend)
        $this->actingAs($admin);
        Livewire::test(AdminDashboard::class)
            ->call('reviewNchVerification', $doctor->id, 'verified')
            ->call('reviewNchVerification', $doctor->id, 'verified');

        $this->assertSame('verified', $doctor->fresh()->nch_verification_status);
        Mail::assertSent(NchVerificationStatusMail::class, 3); // more_info_required + resubmission + verified
    }

    public function test_public_directory_excludes_unapproved_doctors_and_only_shows_verified_badge_when_verified(): void
    {
        $this->createDoctorWithUser('unapproved@clinic.pk', 'pending', 'verified');
        [$u2, $approvedUnverified] = $this->createDoctorWithUser('approved-unverified@clinic.pk', 'approved', 'more_info_required');
        $approvedUnverified->update(['full_name' => 'Dr. Approved Unverified']);

        [$u3, $approvedVerified] = $this->createDoctorWithUser('approved-verified@clinic.pk', 'approved', 'verified');
        $approvedVerified->update(['full_name' => 'Dr. Approved Verified']);

        Livewire::test(DoctorDirectory::class)
            ->assertDontSee('Dr. Verification Test')
            ->assertSee('Dr. Approved Unverified')
            ->assertSee('Dr. Approved Verified');

        $this->get(route('doctors.show', $approvedUnverified->slug))
            ->assertOk()
            ->assertDontSee('NCH Verified');

        $this->get(route('doctors.show', $approvedVerified->slug))
            ->assertOk()
            ->assertSee('NCH Verified');
    }
}
