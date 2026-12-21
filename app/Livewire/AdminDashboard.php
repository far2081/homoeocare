<?php

namespace App\Livewire;

use App\Mail\DoctorApplicationStatusMail;
use App\Mail\NchVerificationStatusMail;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\ClinicExpense;
use App\Models\ClinicPayment;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\DoctorReview;
use App\Models\DoctorSubscription;
use App\Models\MedicalStore;
use App\Models\PatientComplaint;
use App\Models\PaymentMethod;
use App\Models\PlatformSetting;
use App\Models\Prescription;
use App\Models\ReviewReport;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionSetting;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Admin Dashboard — HOMEOCARE Pakistan')]
class AdminDashboard extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $appointmentSearch = '';
    public string $appointmentStatusFilter = 'all';
    public string $reviewSearch = '';
    public string $reviewFilter = 'all';
    public string $activeTab = 'doctors'; // doctors, appointments, reviews, messages

    public ?int $viewingDoctorId = null;
    public ?int $viewingAppointmentId = null;
    public ?int $viewingReviewId = null;
    public ?int $viewingPaymentId = null;
    public string $adminNotes = '';
    public string $verificationReason = '';
    public string $moderationReason = '';
    public string $paymentRejectionReason = '';
    public string $flashMessage = '';

    // Subscription Plan Management fields
    public ?int $editingPlanId = null;
    public string $planName = '';
    public string $planDescription = '';
    public int $planPricePkr = 2000;
    public int $planDurationDays = 30;
    public bool $planTrialEligible = true;
    public int $planTrialDays = 14;
    public string $planFeaturesText = '';
    public ?int $planMaxMonthlyAppointments = null;
    public array $planRestrictedFeatures = [];

    // Payment Method Management fields
    public string $pmName = '';
    public string $pmAccountTitle = '';
    public string $pmAccountNumber = '';
    public string $pmInstructions = '';

    // Feature Gating Settings
    public array $gatedFeatures = [];

    // Platform Revenue Date Filters
    public string $revFromDate = '';
    public string $revToDate = '';

    // Platform & Notification Settings
    public string $platformName = '';
    public string $platformTagline = '';
    public string $contactEmail = '';
    public string $contactPhone = '';
    public string $whatsappContact = '';
    public string $defaultCurrency = 'PKR';
    public string $appTimezone = 'UTC';
    public string $cancellationPolicy = '';
    public int $defaultAppointmentDuration = 30;
    public bool $doctorApplicationsEnabled = true;
    public bool $patientRegistrationEnabled = true;
    public bool $maintenanceMode = false;
    public $logoUpload = null;
    public $faviconUpload = null;

    public bool $notifyNewDoctorApplication = true;
    public bool $notifyDoctorStatus = true;
    public bool $notifyNewAppointment = true;
    public bool $notifyAppointmentStatus = true;
    public bool $notifyPaymentSubmitted = true;
    public bool $notifyPaymentStatus = true;
    public bool $notifySubscriptionExpiry = true;

    public function mount(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->redirectRoute('admin.login', navigate: false);
            return;
        }

        $this->gatedFeatures = SubscriptionSetting::getGatedFeatures();
        $this->loadPlatformSettings();
    }

    protected function loadPlatformSettings(): void
    {
        $s = PlatformSetting::allSettings();
        $this->platformName = $s['platform_name'];
        $this->platformTagline = $s['tagline'];
        $this->contactEmail = $s['contact_email'];
        $this->contactPhone = $s['contact_phone'];
        $this->whatsappContact = $s['whatsapp_contact'];
        $this->defaultCurrency = $s['default_currency'];
        $this->appTimezone = $s['app_timezone'];
        $this->cancellationPolicy = $s['cancellation_policy'];
        $this->defaultAppointmentDuration = (int) $s['default_appointment_duration'];
        $this->doctorApplicationsEnabled = $s['doctor_applications_enabled'] === '1';
        $this->patientRegistrationEnabled = $s['patient_registration_enabled'] === '1';
        $this->maintenanceMode = $s['maintenance_mode'] === '1';

        $this->notifyNewDoctorApplication = $s['notify_new_doctor_application'] === '1';
        $this->notifyDoctorStatus = $s['notify_doctor_status'] === '1';
        $this->notifyNewAppointment = $s['notify_new_appointment'] === '1';
        $this->notifyAppointmentStatus = $s['notify_appointment_status'] === '1';
        $this->notifyPaymentSubmitted = $s['notify_payment_submitted'] === '1';
        $this->notifyPaymentStatus = $s['notify_payment_status'] === '1';
        $this->notifySubscriptionExpiry = $s['notify_subscription_expiry'] === '1';
    }

    public function savePlatformSettings(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $this->validate([
            'platformName' => 'required|string|min:2|max:120',
            'platformTagline' => 'required|string|min:2|max:120',
            'contactEmail' => 'required|email|max:150',
            'contactPhone' => 'required|string|min:5|max:40',
            'whatsappContact' => 'nullable|string|max:30',
            'defaultCurrency' => 'required|string|in:PKR,USD',
            'appTimezone' => 'required|timezone',
            'cancellationPolicy' => 'required|string|min:5|max:500',
            'defaultAppointmentDuration' => 'required|integer|in:15,20,30,45,60',
            'logoUpload' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'faviconUpload' => 'nullable|file|mimes:png,ico,jpg,jpeg|max:1024',
        ]);

        PlatformSetting::set('platform_name', $validated['platformName']);
        PlatformSetting::set('tagline', $validated['platformTagline']);
        PlatformSetting::set('contact_email', $validated['contactEmail']);
        PlatformSetting::set('contact_phone', $validated['contactPhone']);
        PlatformSetting::set('whatsapp_contact', $validated['whatsappContact'] ?? '');
        PlatformSetting::set('default_currency', $validated['defaultCurrency']);
        PlatformSetting::set('app_timezone', $validated['appTimezone']);
        PlatformSetting::set('cancellation_policy', $validated['cancellationPolicy']);
        PlatformSetting::set('default_appointment_duration', (string) $validated['defaultAppointmentDuration']);
        PlatformSetting::set('doctor_applications_enabled', $this->doctorApplicationsEnabled ? '1' : '0');
        PlatformSetting::set('patient_registration_enabled', $this->patientRegistrationEnabled ? '1' : '0');
        PlatformSetting::set('maintenance_mode', $this->maintenanceMode ? '1' : '0');

        PlatformSetting::set('notify_new_doctor_application', $this->notifyNewDoctorApplication ? '1' : '0');
        PlatformSetting::set('notify_doctor_status', $this->notifyDoctorStatus ? '1' : '0');
        PlatformSetting::set('notify_new_appointment', $this->notifyNewAppointment ? '1' : '0');
        PlatformSetting::set('notify_appointment_status', $this->notifyAppointmentStatus ? '1' : '0');
        PlatformSetting::set('notify_payment_submitted', $this->notifyPaymentSubmitted ? '1' : '0');
        PlatformSetting::set('notify_payment_status', $this->notifyPaymentStatus ? '1' : '0');
        PlatformSetting::set('notify_subscription_expiry', $this->notifySubscriptionExpiry ? '1' : '0');

        if ($this->logoUpload instanceof UploadedFile) {
            $ext = strtolower($this->logoUpload->getClientOriginalExtension() ?: 'png');
            $path = $this->logoUpload->storeAs('branding', 'logo-' . Str::random(8) . '.' . $ext, 'public');
            PlatformSetting::set('logo_path', $path);
            $this->logoUpload = null;
        }

        if ($this->faviconUpload instanceof UploadedFile) {
            $ext = strtolower($this->faviconUpload->getClientOriginalExtension() ?: 'png');
            $path = $this->faviconUpload->storeAs('branding', 'favicon-' . Str::random(8) . '.' . $ext, 'public');
            PlatformSetting::set('favicon_path', $path);
            $this->faviconUpload = null;
        }

        $this->flashMessage = 'Platform & notification settings saved successfully.';
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('admin.login', navigate: false);
    }

    public function viewDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $this->viewingDoctorId = $doctor->id;
        $this->adminNotes = $doctor->admin_notes ?? '';
        $this->verificationReason = $doctor->nch_review_reason ?? '';
        $this->resetErrorBag('verificationReason');
    }

    public function closeModal(): void
    {
        $this->viewingDoctorId = null;
        $this->viewingAppointmentId = null;
        $this->viewingReviewId = null;
        $this->viewingPaymentId = null;
        $this->adminNotes = '';
        $this->verificationReason = '';
        $this->moderationReason = '';
        $this->paymentRejectionReason = '';
        $this->resetErrorBag(['verificationReason', 'moderationReason', 'paymentRejectionReason']);
    }

    public function saveSubscriptionPlan(): void
    {
        $validated = $this->validate([
            'planName' => 'required|string|min:2|max:100',
            'planDescription' => 'nullable|string|max:500',
            'planPricePkr' => 'required|integer|min:0|max:500000',
            'planDurationDays' => 'required|integer|min:1|max:3650',
            'planTrialEligible' => 'boolean',
            'planTrialDays' => 'required|integer|min:0|max:90',
            'planFeaturesText' => 'nullable|string|max:1000',
            'planMaxMonthlyAppointments' => 'nullable|integer|min:1|max:10000',
        ]);

        $features = array_values(array_filter(array_map('trim', explode(',', $validated['planFeaturesText'] ?? ''))));

        $payload = [
            'name' => $validated['planName'],
            'description' => $validated['planDescription'] ?: null,
            'price_pkr' => $validated['planPricePkr'],
            'duration_days' => $validated['planDurationDays'],
            'trial_eligible' => $validated['planTrialEligible'],
            'trial_days' => $validated['planTrialDays'],
            'features' => $features,
            'restricted_features' => array_values($this->planRestrictedFeatures),
            'max_monthly_appointments' => $validated['planMaxMonthlyAppointments'],
        ];

        if ($this->editingPlanId) {
            $plan = SubscriptionPlan::findOrFail($this->editingPlanId);
            $plan->update($payload);
            $this->flashMessage = "Plan '{$plan->name}' updated.";
        } else {
            $payload['slug'] = SubscriptionPlan::generateUniqueSlug($validated['planName']);
            $payload['status'] = 'active';
            $plan = SubscriptionPlan::create($payload);
            $this->flashMessage = "Plan '{$plan->name}' created.";
        }

        $this->cancelEditPlan();
    }

    public function editPlan(int $id): void
    {
        $plan = SubscriptionPlan::findOrFail($id);
        $this->editingPlanId = $plan->id;
        $this->planName = $plan->name;
        $this->planDescription = $plan->description ?? '';
        $this->planPricePkr = $plan->price_pkr;
        $this->planDurationDays = $plan->duration_days;
        $this->planTrialEligible = $plan->trial_eligible;
        $this->planTrialDays = $plan->trial_days;
        $this->planFeaturesText = implode(', ', $plan->features ?? []);
        $this->planMaxMonthlyAppointments = $plan->max_monthly_appointments;
        $this->planRestrictedFeatures = $plan->restricted_features ?? [];
    }

    public function cancelEditPlan(): void
    {
        $this->editingPlanId = null;
        $this->planName = '';
        $this->planDescription = '';
        $this->planPricePkr = 2000;
        $this->planDurationDays = 30;
        $this->planTrialEligible = true;
        $this->planTrialDays = 14;
        $this->planFeaturesText = '';
        $this->planMaxMonthlyAppointments = null;
        $this->planRestrictedFeatures = [];
    }

    public function setPlanStatus(int $id, string $status): void
    {
        if (!in_array($status, ['active', 'inactive', 'archived'], true)) {
            return;
        }
        $plan = SubscriptionPlan::findOrFail($id);
        $plan->update(['status' => $status]);
        $this->flashMessage = "Plan '{$plan->name}' marked as {$status}.";
    }

    public function savePaymentMethod(): void
    {
        $validated = $this->validate([
            'pmName' => 'required|string|min:2|max:80',
            'pmAccountTitle' => 'nullable|string|max:120',
            'pmAccountNumber' => 'nullable|string|max:120',
            'pmInstructions' => 'nullable|string|max:500',
        ]);

        $code = \Illuminate\Support\Str::slug($validated['pmName'], '_');
        PaymentMethod::updateOrCreate(
            ['code' => $code],
            [
                'name' => $validated['pmName'],
                'account_title' => $validated['pmAccountTitle'] ?: null,
                'account_number' => $validated['pmAccountNumber'] ?: null,
                'instructions' => $validated['pmInstructions'] ?: null,
                'is_active' => true,
            ]
        );

        $this->reset(['pmName', 'pmAccountTitle', 'pmAccountNumber', 'pmInstructions']);
        $this->flashMessage = 'Payment method saved.';
    }

    public function togglePaymentMethod(int $id): void
    {
        $pm = PaymentMethod::findOrFail($id);
        $pm->update(['is_active' => !$pm->is_active]);
    }

    public function saveGatedFeatures(): void
    {
        SubscriptionSetting::setGatedFeatures($this->gatedFeatures);
        $this->flashMessage = 'Subscription feature access settings updated.';
    }

    public function viewPayment(int $id): void
    {
        $payment = SubscriptionPayment::findOrFail($id);
        $this->viewingPaymentId = $payment->id;
        $this->paymentRejectionReason = $payment->rejection_reason ?? '';
        $this->resetErrorBag('paymentRejectionReason');
    }

    public function approvePayment(int $id): void
    {
        $payment = SubscriptionPayment::findOrFail($id);
        $sub = app(SubscriptionService::class)->approvePayment($payment, Auth::user());

        if (!$sub) {
            $this->flashMessage = "Payment #{$id} was already processed.";
            return;
        }

        $this->viewingPaymentId = null;
        $this->flashMessage = "Payment #{$id} approved and subscription activated.";
    }

    public function rejectPayment(int $id): void
    {
        $this->validate([
            'paymentRejectionReason' => 'required|string|min:5|max:500',
        ], [
            'paymentRejectionReason.required' => 'Please provide a rejection reason.',
        ]);

        $payment = SubscriptionPayment::findOrFail($id);
        $ok = app(SubscriptionService::class)->rejectPayment($payment, Auth::user(), $this->paymentRejectionReason);

        if (!$ok) {
            $this->flashMessage = "Payment #{$id} was already processed.";
            return;
        }

        $this->viewingPaymentId = null;
        $this->paymentRejectionReason = '';
        $this->flashMessage = "Payment #{$id} rejected.";
    }

    public function viewReview(int $id): void
    {
        $review = DoctorReview::findOrFail($id);
        $this->viewingReviewId = $review->id;
        $this->moderationReason = $review->moderation_reason ?? '';
        $this->resetErrorBag('moderationReason');
    }

    public function moderateReview(int $id, string $status): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        if (!in_array($status, ['approved', 'hidden', 'removed'], true)) {
            return;
        }

        if (in_array($status, ['hidden', 'removed'], true)) {
            $this->validate([
                'moderationReason' => 'required|string|min:5|max:500',
            ], [
                'moderationReason.required' => 'Please provide a moderation reason when hiding or removing a review.',
            ]);
        }

        $review = DoctorReview::findOrFail($id);
        $review->update([
            'status' => $status,
            'moderation_reason' => in_array($status, ['hidden', 'removed'], true)
                ? trim($this->moderationReason)
                : ($this->moderationReason ? trim($this->moderationReason) : null),
            'moderated_by' => Auth::id(),
            'moderated_at' => now(),
        ]);

        ReviewReport::where('doctor_review_id', $review->id)
            ->where('status', 'open')
            ->update(['status' => 'reviewed']);

        $this->flashMessage = "Review #{$review->id} marked as {$status}.";
    }

    public function dismissReviewReports(int $id): void
    {
        ReviewReport::where('doctor_review_id', $id)
            ->where('status', 'open')
            ->update(['status' => 'dismissed']);

        $this->flashMessage = "Open reports dismissed for review #{$id}.";
    }

    public function viewAppointment(int $id): void
    {
        $this->viewingAppointmentId = Appointment::findOrFail($id)->id;
    }

    public function saveNotes(): void
    {
        if ($this->viewingDoctorId) {
            $doctor = Doctor::findOrFail($this->viewingDoctorId);
            $doctor->update(['admin_notes' => $this->adminNotes]);
            $this->flashMessage = "Notes saved for {$doctor->full_name}.";
        }
    }

    public function approveDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $wasApproved = $doctor->application_status === 'approved';

        // Approving listing does NOT alter NCH verification status — kept strictly separate
        $doctor->update(['application_status' => 'approved']);

        if (!$wasApproved && !empty($doctor->email) && PlatformSetting::isEnabled('notify_doctor_status')) {
            try {
                Mail::to($doctor->email)->send(new DoctorApplicationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Application approved for {$doctor->full_name}. NCH verification remains '{$doctor->nch_verification_status}'.";
    }

    public function rejectDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $wasRejected = $doctor->application_status === 'rejected';

        $doctor->update(['application_status' => 'rejected']);

        if (!$wasRejected && !empty($doctor->email) && PlatformSetting::isEnabled('notify_doctor_status')) {
            try {
                Mail::to($doctor->email)->send(new DoctorApplicationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Application rejected for {$doctor->full_name}.";
    }

    public function setPendingDoctor(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['application_status' => 'pending']);
        $this->flashMessage = "Application moved back to pending for {$doctor->full_name}.";
    }

    public function updateNchVerification(int $id, string $status): void
    {
        if (!in_array($status, ['unverified', 'pending_review', 'verified', 'rejected', 'more_info_required'], true)) {
            return;
        }
        $doctor = Doctor::findOrFail($id);
        $changed = $doctor->nch_verification_status !== $status;

        $doctor->update([
            'nch_verification_status' => $status,
            'nch_reviewed_at' => now(),
        ]);

        if ($changed && !empty($doctor->email) && in_array($status, ['verified', 'rejected', 'more_info_required'], true)) {
            try {
                Mail::to($doctor->email)->send(new NchVerificationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "NCH verification status updated to '{$status}' for {$doctor->full_name}.";
    }

    public function reviewNchVerification(int $id, string $status): void
    {
        if (!in_array($status, ['verified', 'rejected', 'more_info_required'], true)) {
            return;
        }

        if (in_array($status, ['rejected', 'more_info_required'], true)) {
            $this->validate([
                'verificationReason' => 'required|string|min:5|max:1000',
            ], [
                'verificationReason.required' => 'Please provide a reason or review note when rejecting or requesting more information.',
            ]);
        }

        $doctor = Doctor::findOrFail($id);
        $changed = $doctor->nch_verification_status !== $status;

        $doctor->update([
            'nch_verification_status' => $status,
            'nch_reviewed_at' => now(),
            'nch_review_reason' => in_array($status, ['rejected', 'more_info_required'], true)
                ? trim($this->verificationReason)
                : ($this->verificationReason ? trim($this->verificationReason) : null),
        ]);

        if ($changed && !empty($doctor->email)) {
            try {
                Mail::to($doctor->email)->send(new NchVerificationStatusMail($doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "NCH verification marked as '" . str_replace('_', ' ', $status) . "' for {$doctor->full_name}.";
    }

    public function toggleDoctorAccountSuspension(int $doctorId): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $doctor = Doctor::with('user')->findOrFail($doctorId);
        if (!$doctor->user || $doctor->user->id === Auth::id()) {
            return;
        }

        $newState = !$doctor->user->is_suspended;
        $doctor->user->update(['is_suspended' => $newState]);
        $this->flashMessage = $newState
            ? "Account suspended for {$doctor->full_name}."
            : "Account reactivated for {$doctor->full_name}.";
    }

    public function toggleFeatured(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['is_featured' => !$doctor->is_featured]);
        $this->flashMessage = $doctor->is_featured
            ? "{$doctor->full_name} is now featured on the homepage."
            : "{$doctor->full_name} removed from homepage featured list.";
    }

    public function resolvePatientComplaint(int $complaintId, string $status, string $response = ''): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        if (!in_array($status, PatientComplaint::STATUSES, true)) {
            return;
        }

        $complaint = PatientComplaint::findOrFail($complaintId);
        $complaint->update([
            'status' => $status,
            'admin_response' => trim($response) !== '' ? trim($response) : ($complaint->admin_response ?: 'Reviewed by administration.'),
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $this->flashMessage = "Complaint #{$complaint->id} updated to " . str_replace('_', ' ', $status) . '.';
    }

    public function render()
    {
        $stats = [
            'total_doctors' => Doctor::count(),
            'pending_applications' => Doctor::where('application_status', 'pending')->count(),
            'approved_doctors' => Doctor::where('application_status', 'approved')->count(),
            'rejected_applications' => Doctor::where('application_status', 'rejected')->count(),
            'clinics' => Clinic::count(),
            'stores' => MedicalStore::count(),
        ];

        $doctorQuery = Doctor::withCount('verificationDocuments');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $doctorQuery->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('city', 'like', $term)
                  ->orWhere('nch_registration_number', 'like', $term)
                  ->orWhere('clinic_name', 'like', $term);
            });
        }

        match ($this->statusFilter) {
            'pending', 'approved', 'rejected' => $doctorQuery->where('application_status', $this->statusFilter),
            'nch_pending' => $doctorQuery->where('nch_verification_status', 'pending_review'),
            'nch_verified' => $doctorQuery->where('nch_verification_status', 'verified'),
            'nch_unverified' => $doctorQuery->whereIn('nch_verification_status', ['unverified', 'rejected', 'more_info_required']),
            default => null,
        };

        $doctors = $doctorQuery->latest()->paginate(10);
        $selectedDoctor = $this->viewingDoctorId
            ? Doctor::with('verificationDocuments')->find($this->viewingDoctorId)
            : null;
        $selectedAppointment = $this->viewingAppointmentId
            ? Appointment::with('doctor')->find($this->viewingAppointmentId)
            : null;

        $apptQuery = Appointment::with('doctor');

        if ($this->appointmentSearch !== '') {
            $term = '%' . trim($this->appointmentSearch) . '%';
            $apptQuery->where(function ($q) use ($term) {
                $q->where('patient_name', 'like', $term)
                  ->orWhere('preferred_date', 'like', $term)
                  ->orWhereHas('doctor', function ($dq) use ($term) {
                      $dq->where('full_name', 'like', $term)
                         ->orWhere('clinic_name', 'like', $term);
                  });
            });
        }

        if ($this->appointmentStatusFilter !== 'all') {
            $apptQuery->where('status', $this->appointmentStatusFilter);
        }

        $appointments = $apptQuery->orderByDesc('preferred_date')->latest()->take(50)->get();

        // Detect any scheduling conflicts (same doctor_id + preferred_date + slot_start_time with >1 active booking)
        $conflictKeys = Appointment::whereIn('status', ['requested', 'confirmed'])
            ->whereNotNull('slot_start_time')
            ->selectRaw('doctor_id, preferred_date, slot_start_time, COUNT(*) as cnt')
            ->groupBy('doctor_id', 'preferred_date', 'slot_start_time')
            ->having('cnt', '>', 1)
            ->get()
            ->map(fn ($r) => $r->doctor_id . '|' . \Carbon\Carbon::parse($r->preferred_date)->toDateString() . '|' . $r->slot_start_time)
            ->all();

        $reviewQuery = DoctorReview::with(['doctor', 'patient'])
            ->withCount(['reports as open_reports_count' => fn ($q) => $q->where('status', 'open')]);

        if ($this->reviewSearch !== '') {
            $term = '%' . trim($this->reviewSearch) . '%';
            $reviewQuery->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('comment', 'like', $term)
                  ->orWhereHas('doctor', fn ($dq) => $dq->where('full_name', 'like', $term))
                  ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'like', $term));
            });
        }

        match ($this->reviewFilter) {
            'pending', 'approved', 'hidden', 'removed' => $reviewQuery->where('status', $this->reviewFilter),
            'reported' => $reviewQuery->whereHas('reports', fn ($rq) => $rq->where('status', 'open')),
            default => null,
        };

        $reviews = $reviewQuery->latest()->take(50)->get();
        $selectedReview = $this->viewingReviewId
            ? DoctorReview::with(['doctor', 'patient', 'reports.reporter'])->find($this->viewingReviewId)
            : null;
        $pendingReviewsCount = DoctorReview::where('status', 'pending')->count();

        app(SubscriptionService::class)->syncExpiredSubscriptions();

        $subPayBase = SubscriptionPayment::query()
            ->when($this->revFromDate !== '', fn ($q) => $q->whereDate('created_at', '>=', $this->revFromDate))
            ->when($this->revToDate !== '', fn ($q) => $q->whereDate('created_at', '<=', $this->revToDate));

        $revenueStats = [
            'active_subscribers' => DoctorSubscription::where('status', 'active')->where('ends_at', '>', now())->count(),
            'trial_users' => DoctorSubscription::where('status', 'trial')->where('ends_at', '>', now())->count(),
            'expired_subscriptions' => DoctorSubscription::where('status', 'expired')->count(),
            'pending_payments' => (clone $subPayBase)->where('status', 'pending')->count(),
            'approved_payments' => (clone $subPayBase)->where('status', 'approved')->count(),
            'rejected_payments' => (clone $subPayBase)->where('status', 'rejected')->count(),
            'total_revenue_pkr' => (int) (clone $subPayBase)->where('status', 'approved')->sum('amount_pkr'),
        ];

        $doctorClinicAggregateStats = [
            'total_clinic_fees_billed' => round((float) ClinicPayment::where('status', '!=', 'refunded')->sum('total_fee'), 2),
            'total_clinic_collections' => round((float) ClinicPayment::where('status', '!=', 'refunded')->sum('amount_paid'), 2),
            'total_clinic_outstanding' => round((float) ClinicPayment::whereIn('status', ['pending', 'partially_paid'])->sum('remaining_balance'), 2),
            'total_clinic_expenses' => round((float) ClinicExpense::sum('amount'), 2),
            'active_clinics_recording' => ClinicPayment::distinct('doctor_id')->count('doctor_id'),
        ];

        $monthlyRevenue = SubscriptionPayment::where('status', 'approved')
            ->get()
            ->groupBy(fn ($p) => ($p->reviewed_at ?? $p->created_at)->format('Y-m'))
            ->map(fn ($group, $month) => ['month' => $month, 'total' => $group->sum('amount_pkr'), 'count' => $group->count()])
            ->sortKeysDesc()
            ->values();

        $subscriptionPlans = SubscriptionPlan::withCount('subscriptions')->latest()->get();
        $paymentMethodsList = PaymentMethod::orderBy('id')->get();
        $subscriptionPayments = SubscriptionPayment::with(['doctor', 'plan', 'reviewer'])->latest()->take(50)->get();
        $selectedPayment = $this->viewingPaymentId
            ? SubscriptionPayment::with(['doctor', 'plan', 'reviewer'])->find($this->viewingPaymentId)
            : null;

        $operationalStats = [
            'incomplete_onboarding' => Doctor::where('application_status', 'approved')->whereNull('onboarding_completed_at')->count(),
            'completed_onboarding' => Doctor::where('application_status', 'approved')->whereNotNull('onboarding_completed_at')->count(),
            'awaiting_nch' => Doctor::where('nch_verification_status', 'pending_review')->count(),
            'upcoming_appointments' => Appointment::whereDate('preferred_date', '>=', now()->toDateString())->where('status', '!=', 'cancelled')->count(),
            'expiring_soon' => DoctorSubscription::whereIn('status', ['active', 'trial'])->whereBetween('ends_at', [now(), now()->addDays(7)])->count(),
            'total_consultations' => Consultation::count(),
            'total_prescriptions' => Prescription::count(),
            'suspended_accounts' => User::where('is_suspended', true)->count(),
        ];

        $messages = ContactMessage::latest()->take(20)->get();
        $patientComplaints = PatientComplaint::with(['patient', 'doctor'])->latest()->take(30)->get();

        return view('livewire.admin-dashboard', compact(
            'stats',
            'operationalStats',
            'doctors',
            'selectedDoctor',
            'selectedAppointment',
            'selectedReview',
            'selectedPayment',
            'appointments',
            'conflictKeys',
            'reviews',
            'pendingReviewsCount',
            'revenueStats',
            'monthlyRevenue',
            'subscriptionPlans',
            'paymentMethodsList',
            'subscriptionPayments',
            'messages',
            'patientComplaints',
            'doctorClinicAggregateStats'
        ));
    }
}
