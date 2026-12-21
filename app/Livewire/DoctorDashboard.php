<?php

namespace App\Livewire;

use App\Mail\AppointmentStatusMail;
use App\Mail\ClinicalUpdateMail;
use App\Mail\NchVerificationStatusMail;
use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\ClinicExpense;
use App\Models\ClinicFinanceAuditLog;
use App\Models\ClinicPayment;
use App\Models\ClinicStaff;
use App\Models\ClinicalAuditLog;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorReview;
use App\Models\DoctorUnavailability;
use App\Models\DoctorVerificationDocument;
use App\Models\PaymentMethod;
use App\Models\PlatformSetting;
use App\Models\Prescription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\AppointmentSlotService;
use App\Services\SubscriptionService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Doctor Dashboard — HOMEOCARE Pakistan')]
class DoctorDashboard extends Component
{
    use WithFileUploads;

    public Doctor $doctor;

    public string $activeTab = 'appointments'; // appointments, availability, profile, verification, reviews, subscription
    public string $scheduleView = 'all'; // all, today, daily, weekly, upcoming
    public string $scheduleDate = '';
    public string $flashMessage = '';
    public string $errorMessage = '';

    // Editable clinic/practice fields
    public string $phone = '';
    public string $whatsapp = '';
    public string $city = '';
    public string $clinic_name = '';
    public string $clinic_address = '';
    public string $areas_of_practice = '';
    public string $bio = '';
    public string $consultation_availability = '';
    public ?int $consultation_fee = null;
    public int $experience_years = 5;

    // Availability form fields
    public ?int $editingAvailabilityId = null;
    public int $avail_day_of_week = 1;
    public string $avail_start_time = '16:00';
    public string $avail_end_time = '20:00';
    public int $avail_slot_duration = 30;
    public int $avail_break_minutes = 0;
    public ?int $avail_max_appointments = null;

    // Unavailable date / holiday fields
    public string $unavailable_date = '';
    public string $unavailable_reason = '';

    // NCH Verification submission fields
    public string $nch_registration_number = '';
    public $nch_certificate = null;
    public $qualification_certificate = null;
    public $supporting_document = null;

    // Subscription payment submission fields
    public ?int $selectedPlanId = null;
    public string $selectedPaymentMethod = '';
    public string $transactionReference = '';
    public $paymentProof = null;

    // Patient & Clinical Management fields
    public string $patientSearch = '';
    public ?int $selectedPatientAppointmentId = null;
    public ?int $editingConsultationId = null;
    public string $consultDate = '';
    public string $presentingComplaints = '';
    public string $caseHistory = '';
    public string $observations = '';
    public string $assessment = '';
    public string $consultationNotes = '';
    public string $followUpDate = '';
    public string $followUpInstructions = '';
    public bool $shareWithPatient = true;

    // Prescription fields (doctor-entered only)
    public ?int $rxConsultationId = null;
    public string $rxMedicine = '';
    public string $rxPotency = '';
    public string $rxDosage = '';
    public string $rxInstructions = '';
    public string $rxNotes = '';

    // Follow-up booking slot
    public string $followUpSlotStart = '';

    // Clinic Finance — Payment Tracking
    public ?int $payAppointmentId = null;
    public ?int $payPatientUserId = null;
    public string $payPatientName = '';
    public string $payTotalFee = '';
    public string $payAmountPaid = '';
    public string $payMethod = 'Cash';
    public string $payTransactionRef = '';
    public string $payDate = '';
    public string $payNotes = '';

    // Clinic Finance — Installment update
    public ?int $installmentPaymentId = null;
    public string $installmentAmount = '';
    public string $installmentMethod = 'Cash';

    // Clinic Finance — Filters
    public string $financeSearch = '';
    public string $financeStatusFilter = '';
    public string $financeMethodFilter = '';
    public string $financeDateFilter = '';

    // Clinic Finance — Expenses
    public string $expenseTitle = '';
    public string $expenseCategory = 'Clinic Rent';
    public string $expenseAmount = '';
    public string $expenseDate = '';
    public string $expenseMethod = 'Cash';
    public string $expenseDescription = '';

    // Clinic Finance — Reports
    public string $reportPeriod = 'monthly';
    public string $reportFromDate = '';
    public string $reportToDate = '';

    // Staff Context
    public ?ClinicStaff $staffMember = null;

    // Multi-Medicine Prescription Rows
    public ?int $editingPrescriptionId = null;
    public array $rxItems = [];

    // Daily Practice Dashboard & Staff Booking
    public string $dailyDateFilter = '';
    public string $dailyBranchFilter = '';
    public string $staffBookPatientName = '';
    public string $staffBookPatientPhone = '';
    public string $staffBookPatientEmail = '';
    public string $staffBookBranchId = '';
    public string $staffBookDate = '';
    public string $staffBookSlotStart = '';
    public string $staffBookNotes = '';

    // Multiple Clinic & Branch Management
    public ?int $editingBranchId = null;
    public string $branchName = '';
    public string $branchAddress = '';
    public string $branchCity = 'Karachi';
    public string $branchContact = '';
    public string $branchEmail = '';
    public array $branchWorkingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    public string $branchOpeningTime = '09:00';
    public string $branchClosingTime = '17:00';
    public string $branchBreakStart = '';
    public string $branchBreakEnd = '';
    public int $branchSlotDuration = 30;
    public string $branchMaxDaily = '';
    public string $branchInstructions = '';
    public string $branchDescription = '';

    // Clinic Staff Management
    public ?int $editingStaffId = null;
    public string $staffName = '';
    public string $staffEmail = '';
    public string $staffPassword = '';
    public string $staffRole = 'receptionist';
    public string $staffBranchId = '';
    public array $staffPermissions = [];

    // Clinic Settings
    public int $clinicSlotDuration = 30;
    public string $clinicBreakStart = '';
    public string $clinicBreakEnd = '';
    public string $clinicMaxDaily = '';
    public string $clinicBookingInstructions = '';

    public function mount(): void
    {
        $user = Auth::user();

        if ($user->role === 'staff') {
            $staff = $user->clinicStaff()->with('doctor')->first();
            if (!$staff || !$staff->is_active || !$staff->doctor || $user->is_suspended) {
                abort(403, 'Unauthorized or suspended staff account.');
            }
            $this->staffMember = $staff;
            $this->doctor = $staff->doctor;
            if ($staff->clinic_branch_id) {
                $this->dailyBranchFilter = (string) $staff->clinic_branch_id;
                $this->staffBookBranchId = (string) $staff->clinic_branch_id;
            }
        } else {
            $doctor = $user->doctor;
            if (!$doctor) {
                abort(404, 'Doctor profile not found for this account.');
            }
            $this->doctor = $doctor;
        }

        $tz = config('app.timezone', 'UTC');
        $this->scheduleDate = now($tz)->format('Y-m-d');
        $this->dailyDateFilter = now($tz)->format('Y-m-d');
        $this->staffBookDate = now($tz)->addDay()->format('Y-m-d');
        $this->unavailable_date = now($tz)->addDay()->format('Y-m-d');
        $this->consultDate = now($tz)->format('Y-m-d');
        $this->payDate = now($tz)->format('Y-m-d');
        $this->expenseDate = now($tz)->format('Y-m-d');
        $this->reportFromDate = now($tz)->startOfMonth()->format('Y-m-d');
        $this->reportToDate = now($tz)->format('Y-m-d');
        if ($this->doctor->consultation_fee !== null) {
            $this->payTotalFee = (string) $this->doctor->consultation_fee;
        }
        $this->rxItems = [[
            'medicine' => '',
            'potency' => '',
            'dosage' => '',
            'frequency' => '',
            'duration' => '',
            'instructions' => '',
        ]];
        $this->staffPermissions = ClinicStaff::DEFAULT_PERMISSIONS['receptionist'];
        $this->fillProfileFields();
    }

    public function isOwnerDoctor(): bool
    {
        return $this->staffMember === null;
    }

    public function canDo(string $permission): bool
    {
        if ($this->staffMember === null) {
            return true;
        }

        return $this->staffMember->hasPermission($permission);
    }

    protected function fillProfileFields(): void
    {
        $this->phone = $this->doctor->phone ?? '';
        $this->clinicSlotDuration = (int) ($this->doctor->default_slot_duration ?: 30);
        $this->clinicBreakStart = $this->doctor->break_start ?? '';
        $this->clinicBreakEnd = $this->doctor->break_end ?? '';
        $this->clinicMaxDaily = $this->doctor->max_daily_appointments !== null ? (string) $this->doctor->max_daily_appointments : '';
        $this->clinicBookingInstructions = $this->doctor->booking_instructions ?? '';
        $this->whatsapp = $this->doctor->whatsapp ?? '';
        $this->city = $this->doctor->city ?? '';
        $this->clinic_name = $this->doctor->clinic_name ?? '';
        $this->clinic_address = $this->doctor->clinic_address ?? '';
        $this->areas_of_practice = $this->doctor->areas_of_practice ?? '';
        $this->bio = $this->doctor->bio ?? '';
        $this->consultation_availability = $this->doctor->consultation_availability ?? '';
        $this->consultation_fee = $this->doctor->consultation_fee;
        $this->experience_years = $this->doctor->experience_years ?? 5;
        $this->nch_registration_number = $this->doctor->nch_registration_number ?? '';
    }

    public function saveAvailability(): void
    {
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before configuring booking availability.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'custom_availability')) {
            $this->errorMessage = 'An active subscription is required to manage custom availability. Please renew your plan.';
            return;
        }

        $validated = $this->validate([
            'avail_day_of_week' => 'required|integer|min:0|max:6',
            'avail_start_time' => 'required|date_format:H:i',
            'avail_end_time' => 'required|date_format:H:i|after:avail_start_time',
            'avail_slot_duration' => 'required|integer|in:15,20,30,45,60',
            'avail_break_minutes' => 'required|integer|min:0|max:60',
            'avail_max_appointments' => 'nullable|integer|min:1|max:100',
        ], [
            'avail_end_time.after' => 'End time must be after start time.',
            'avail_slot_duration.in' => 'Consultation duration must be 15, 20, 30, 45, or 60 minutes.',
        ]);

        // Prevent overlapping schedule on the same day
        $overlap = DoctorAvailability::where('doctor_id', $this->doctor->id)
            ->where('day_of_week', $validated['avail_day_of_week'])
            ->when($this->editingAvailabilityId, fn ($q) => $q->where('id', '!=', $this->editingAvailabilityId))
            ->where('start_time', '<', $validated['avail_end_time'])
            ->where('end_time', '>', $validated['avail_start_time'])
            ->exists();

        if ($overlap) {
            $this->addError('avail_start_time', 'This time range overlaps with an existing schedule on the selected day.');
            return;
        }

        $payload = [
            'doctor_id' => $this->doctor->id,
            'day_of_week' => $validated['avail_day_of_week'],
            'start_time' => $validated['avail_start_time'],
            'end_time' => $validated['avail_end_time'],
            'slot_duration_minutes' => $validated['avail_slot_duration'],
            'break_minutes' => $validated['avail_break_minutes'],
            'max_appointments' => $validated['avail_max_appointments'],
            'is_active' => true,
        ];

        if ($this->editingAvailabilityId) {
            $avail = DoctorAvailability::where('id', $this->editingAvailabilityId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();
            $avail->update($payload);
            $this->flashMessage = 'Availability schedule updated.';
        } else {
            DoctorAvailability::create($payload);
            $this->flashMessage = 'Availability schedule added.';
        }

        $this->cancelEditAvailability();
    }

    public function editAvailability(int $id): void
    {
        $avail = DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->editingAvailabilityId = $avail->id;
        $this->avail_day_of_week = $avail->day_of_week;
        $this->avail_start_time = $avail->start_time;
        $this->avail_end_time = $avail->end_time;
        $this->avail_slot_duration = $avail->slot_duration_minutes;
        $this->avail_break_minutes = $avail->break_minutes;
        $this->avail_max_appointments = $avail->max_appointments;
    }

    public function cancelEditAvailability(): void
    {
        $this->editingAvailabilityId = null;
        $this->avail_start_time = '16:00';
        $this->avail_end_time = '20:00';
        $this->avail_slot_duration = 30;
        $this->avail_break_minutes = 0;
        $this->avail_max_appointments = null;
    }

    public function toggleAvailability(int $id): void
    {
        $avail = DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();
        $avail->update(['is_active' => !$avail->is_active]);
    }

    public function deleteAvailability(int $id): void
    {
        DoctorAvailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->delete();
        $this->flashMessage = 'Availability schedule removed.';
    }

    public function addUnavailability(): void
    {
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before managing clinic holidays.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'custom_availability')) {
            $this->errorMessage = 'An active subscription is required to manage clinic holidays. Please renew your plan.';
            return;
        }

        $validated = $this->validate([
            'unavailable_date' => 'required|date|after_or_equal:today',
            'unavailable_reason' => 'nullable|string|max:150',
        ]);

        DoctorUnavailability::updateOrCreate(
            [
                'doctor_id' => $this->doctor->id,
                'unavailable_date' => $validated['unavailable_date'],
            ],
            [
                'reason' => $validated['unavailable_reason'] ?: 'Clinic Closed / Unavailable',
            ]
        );

        $this->unavailable_reason = '';
        $this->flashMessage = 'Unavailable date / holiday saved.';
    }

    public function removeUnavailability(int $id): void
    {
        DoctorUnavailability::where('id', $id)
            ->where('doctor_id', $this->doctor->id)
            ->delete();
        $this->flashMessage = 'Unavailable date removed.';
    }

    public function updateProfile(): void
    {
        $validated = $this->validate([
            'phone' => 'required|string|min:7|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'city' => 'required|string|max:80',
            'clinic_name' => 'required|string|min:2|max:150',
            'clinic_address' => 'required|string|min:5|max:255',
            'areas_of_practice' => 'required|string|min:3|max:255',
            'bio' => 'nullable|string|max:1000',
            'consultation_availability' => 'required|string|min:3|max:150',
            'consultation_fee' => 'nullable|integer|min:0|max:50000',
            'experience_years' => 'required|integer|min:0|max:70',
        ]);

        $this->doctor->update($validated);
        $this->doctor->refresh();
        $this->flashMessage = 'Practice profile updated successfully.';
    }

    public function submitVerification(): void
    {
        if ($this->doctor->nch_verification_status === 'verified') {
            return;
        }

        $this->validate([
            'nch_registration_number' => 'required|string|min:3|max:80',
            'nch_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'qualification_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'supporting_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'nch_certificate.required' => 'Please upload your NCH registration certificate (PDF, JPG, or PNG).',
            'nch_certificate.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
            'qualification_certificate.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
            'supporting_document.mimes' => 'Only PDF, JPG, and PNG files are allowed.',
        ]);

        $this->storeVerificationDocument($this->nch_certificate, 'nch_certificate');

        if ($this->qualification_certificate instanceof UploadedFile) {
            $this->storeVerificationDocument($this->qualification_certificate, 'qualification_certificate');
        }

        if ($this->supporting_document instanceof UploadedFile) {
            $this->storeVerificationDocument($this->supporting_document, 'supporting_document');
        }

        $this->doctor->update([
            'nch_registration_number' => $this->nch_registration_number,
            'nch_verification_status' => 'pending_review',
            'nch_submitted_at' => now(),
        ]);

        $this->doctor->refresh();
        $this->reset(['nch_certificate', 'qualification_certificate', 'supporting_document']);

        if (!empty($this->doctor->email)) {
            try {
                Mail::to($this->doctor->email)->send(new NchVerificationStatusMail($this->doctor));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = 'NCH verification documents submitted for administrative review.';
    }

    protected function storeVerificationDocument(UploadedFile $file, string $type): void
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $safeFilename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $file->storeAs('nch-documents/' . $this->doctor->id, $safeFilename, 'local');

        DoctorVerificationDocument::create([
            'doctor_id' => $this->doctor->id,
            'document_type' => $type,
            'stored_path' => $storedPath,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 150, ''),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize() ?? 0,
        ]);
    }

    public function updateAppointmentStatus(int $appointmentId, string $status): void
    {
        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before managing patient appointments.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'appointment_management')) {
            $this->errorMessage = 'An active subscription is required to manage appointment statuses. Please renew your plan.';
            return;
        }

        if (!in_array($status, ['confirmed', 'completed', 'cancelled'], true)) {
            return;
        }

        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($appointment->status === $status) {
            return;
        }

        if ($status === 'completed' && $appointment->status !== 'confirmed') {
            return;
        }

        $updateData = ['status' => $status];
        if ($status === 'cancelled') {
            $updateData['active_slot_key'] = null;
        }

        $appointment->update($updateData);

        if (in_array($status, ['confirmed', 'cancelled'], true) && !empty($appointment->patient_email) && PlatformSetting::isEnabled('notify_appointment_status')) {
            try {
                Mail::to($appointment->patient_email)->send(new AppointmentStatusMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->flashMessage = "Appointment for {$appointment->patient_name} marked as {$status}.";
    }

    public function startTrial(int $planId): void
    {
        $plan = SubscriptionPlan::where('id', $planId)->where('status', 'active')->firstOrFail();
        $service = app(SubscriptionService::class);

        if (!$service->canStartTrial($this->doctor, $plan)) {
            $this->errorMessage = 'You are not eligible for a free trial on this plan.';
            return;
        }

        $sub = $service->activateTrial($this->doctor, $plan);
        if (!$sub) {
            $this->errorMessage = 'Unable to activate free trial.';
            return;
        }

        $this->errorMessage = '';
        $this->flashMessage = "Free {$plan->trial_days}-day trial activated for {$plan->name}.";
    }

    public function submitSubscriptionPayment(): void
    {
        $this->errorMessage = '';

        $validated = $this->validate([
            'selectedPlanId' => 'required|integer|exists:subscription_plans,id',
            'selectedPaymentMethod' => 'required|string|max:80',
            'transactionReference' => 'required|string|min:4|max:120',
            'paymentProof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'selectedPlanId.required' => 'Please select a subscription plan.',
            'paymentProof.required' => 'Please upload your payment receipt or screenshot (PDF, JPG, or PNG).',
        ]);

        $plan = SubscriptionPlan::where('id', $validated['selectedPlanId'])
            ->where('status', 'active')
            ->firstOrFail();

        $duplicatePending = SubscriptionPayment::where('doctor_id', $this->doctor->id)
            ->where('status', 'pending')
            ->where(function ($q) use ($plan, $validated) {
                $q->where('subscription_plan_id', $plan->id)
                  ->orWhere('transaction_reference', trim($validated['transactionReference']));
            })
            ->exists();

        if ($duplicatePending) {
            $this->errorMessage = 'A pending payment request with this plan or transaction reference already exists.';
            return;
        }

        app(SubscriptionService::class)->submitPayment(
            $this->doctor,
            $plan,
            $validated['selectedPaymentMethod'],
            $validated['transactionReference'],
            $this->paymentProof
        );

        $this->reset(['transactionReference', 'paymentProof']);
        $this->flashMessage = 'Payment request submitted for administrator verification.';
    }

    public function dismissOnboarding(): void
    {
        $this->doctor->update(['onboarding_dismissed' => true]);
        $this->doctor->refresh();
    }

    public function selectPatient(int $appointmentId): void
    {
        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->selectedPatientAppointmentId = $appointment->id;
        $this->editingConsultationId = null;
        $this->reset(['presentingComplaints', 'caseHistory', 'observations', 'assessment', 'consultationNotes', 'followUpDate', 'followUpInstructions', 'rxMedicine', 'rxPotency', 'rxDosage', 'rxInstructions', 'rxNotes']);
        $this->consultDate = now(config('app.timezone', 'UTC'))->format('Y-m-d');
        $this->shareWithPatient = true;
    }

    public function editConsultation(int $consultationId): void
    {
        $consult = Consultation::where('id', $consultationId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->editingConsultationId = $consult->id;
        $this->consultDate = $consult->consultation_date->format('Y-m-d');
        $this->presentingComplaints = $consult->presenting_complaints;
        $this->caseHistory = $consult->case_history ?? '';
        $this->observations = $consult->observations ?? '';
        $this->assessment = $consult->assessment ?? '';
        $this->consultationNotes = $consult->consultation_notes ?? '';
        $this->followUpDate = $consult->follow_up_date ? $consult->follow_up_date->format('Y-m-d') : '';
        $this->followUpInstructions = $consult->follow_up_instructions ?? '';
        $this->shareWithPatient = $consult->is_shared_with_patient;
    }

    public function saveConsultation(): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Clinical records are restricted to the treating doctor.');
        }

        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before creating consultation records.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'clinical_records')) {
            $this->errorMessage = 'An active subscription is required to create or update clinical records. Please renew your plan.';
            return;
        }

        if (!$this->selectedPatientAppointmentId) {
            return;
        }

        $validated = $this->validate([
            'consultDate' => 'required|date',
            'presentingComplaints' => 'required|string|min:3|max:2000',
            'caseHistory' => 'nullable|string|max:3000',
            'observations' => 'nullable|string|max:2000',
            'assessment' => 'nullable|string|max:2000',
            'consultationNotes' => 'nullable|string|max:3000',
            'followUpDate' => 'nullable|date|after_or_equal:today',
            'followUpInstructions' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::where('id', $this->selectedPatientAppointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $consultation = DB::transaction(function () use ($validated, $appointment) {
            $payload = [
                'doctor_id' => $this->doctor->id,
                'patient_user_id' => $appointment->user_id,
                'appointment_id' => $appointment->id,
                'patient_name' => $appointment->patient_name,
                'patient_phone' => $appointment->patient_phone,
                'consultation_date' => $validated['consultDate'],
                'presenting_complaints' => $validated['presentingComplaints'],
                'case_history' => $validated['caseHistory'] ?: null,
                'observations' => $validated['observations'] ?: null,
                'assessment' => $validated['assessment'] ?: null,
                'consultation_notes' => $validated['consultationNotes'] ?: null,
                'follow_up_date' => $validated['followUpDate'] ?: null,
                'follow_up_instructions' => $validated['followUpInstructions'] ?: null,
                'is_shared_with_patient' => $this->shareWithPatient,
                'status' => $validated['followUpDate'] ? 'follow_up_scheduled' : 'completed',
            ];

            if ($this->editingConsultationId) {
                $consult = Consultation::where('id', $this->editingConsultationId)
                    ->where('doctor_id', $this->doctor->id)
                    ->firstOrFail();
                $consult->update($payload);
                $action = 'updated';
            } else {
                $consult = Consultation::create($payload);
                $action = 'created';
            }

            ClinicalAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'consultation',
                'record_id' => $consult->id,
                'action' => $action,
                'summary' => ucfirst($action) . ' consultation for ' . $appointment->patient_name,
            ]);

            return $consult;
        });

        if ($this->shareWithPatient && !empty($appointment->patient_email) && PlatformSetting::isEnabled('notify_appointment_status')) {
            try {
                Mail::to($appointment->patient_email)->send(new ClinicalUpdateMail(
                    $this->doctor,
                    $appointment->patient_name,
                    $consultation->follow_up_date ? 'follow_up' : 'consultation',
                    $consultation->follow_up_date?->format('M d, Y')
                ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->editingConsultationId = null;
        $this->rxConsultationId = $consultation->id;
        $this->reset(['presentingComplaints', 'caseHistory', 'observations', 'assessment', 'consultationNotes', 'followUpDate', 'followUpInstructions']);
        $this->errorMessage = '';
        $this->flashMessage = 'Consultation record saved securely.';
    }

    public function scheduleFollowUpAppointment(int $consultationId, ?string $slotStart = null): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Clinical records are restricted to the treating doctor.');
        }

        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before scheduling follow-ups.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'clinical_records')) {
            $this->errorMessage = 'An active subscription is required to schedule follow-up appointments.';
            return;
        }

        $consult = Consultation::with('appointment')
            ->where('id', $consultationId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if (!$consult->follow_up_date) {
            $this->errorMessage = 'Please set a follow-up date on the consultation first.';
            return;
        }

        if ($consult->follow_up_appointment_id) {
            $this->errorMessage = 'A follow-up appointment is already scheduled for this consultation.';
            return;
        }

        $dateStr = $consult->follow_up_date->format('Y-m-d');
        $slotService = app(AppointmentSlotService::class);
        $followUpBranch = $consult->appointment?->clinic_branch_id
            ? ClinicBranch::where('id', $consult->appointment->clinic_branch_id)
                ->where('doctor_id', $this->doctor->id)
                ->where('is_active', true)
                ->first()
            : null;

        try {
            $followUpAppt = DB::transaction(function () use ($consult, $dateStr, $slotStart, $slotService, $followUpBranch) {
                $lockedDoctor = Doctor::where('id', $this->doctor->id)->lockForUpdate()->firstOrFail();
                $slotData = $slotService->getSlotsForDate($lockedDoctor, $dateStr, $followUpBranch);

                $chosen = null;
                if ($slotStart) {
                    $chosen = $slotService->findAvailableSlot($lockedDoctor, $dateStr, $slotStart, $followUpBranch);
                } else {
                    $chosen = $slotData['available'][0] ?? null;
                }

                if (!$chosen) {
                    return null;
                }

                $appt = Appointment::create([
                    'doctor_id' => $lockedDoctor->id,
                    'clinic_branch_id' => $followUpBranch?->id,
                    'user_id' => $consult->patient_user_id,
                    'patient_name' => $consult->patient_name,
                    'patient_phone' => $consult->patient_phone ?? ($consult->appointment?->patient_phone ?? 'N/A'),
                    'patient_email' => $consult->appointment?->patient_email,
                    'preferred_date' => $dateStr,
                    'preferred_time' => $chosen['label'],
                    'slot_start_time' => $chosen['start'],
                    'slot_end_time' => $chosen['end'],
                    'active_slot_key' => $lockedDoctor->id . '|' . $dateStr . '|' . $chosen['start'],
                    'notes' => 'Follow-up visit' . ($consult->follow_up_instructions ? ': ' . $consult->follow_up_instructions : ''),
                    'status' => 'confirmed',
                ]);

                $consult->update([
                    'follow_up_appointment_id' => $appt->id,
                    'status' => 'follow_up_scheduled',
                ]);

                ClinicalAuditLog::create([
                    'doctor_id' => $lockedDoctor->id,
                    'actor_user_id' => Auth::id(),
                    'record_type' => 'consultation',
                    'record_id' => $consult->id,
                    'action' => 'follow_up_scheduled',
                    'summary' => "Scheduled follow-up appointment #{$appt->id} for {$dateStr}",
                ]);

                return $appt;
            });
        } catch (QueryException) {
            $this->errorMessage = 'That follow-up time slot is already booked. Please choose another date or slot.';
            return;
        }

        if (!$followUpAppt) {
            $this->errorMessage = 'No available consultation slots on the selected follow-up date.';
            return;
        }

        if (!empty($followUpAppt->patient_email) && PlatformSetting::isEnabled('notify_appointment_status')) {
            try {
                Mail::to($followUpAppt->patient_email)->send(new ClinicalUpdateMail(
                    $this->doctor,
                    $followUpAppt->patient_name,
                    'follow_up',
                    $followUpAppt->preferred_date->format('M d, Y')
                ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->errorMessage = '';
        $this->flashMessage = "Follow-up appointment confirmed for {$followUpAppt->preferred_date->format('M d, Y')} ({$followUpAppt->preferred_time}).";
    }

    public function addRxRow(): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403);
        }

        $this->rxItems[] = [
            'medicine' => '',
            'potency' => '',
            'dosage' => '',
            'frequency' => '',
            'duration' => '',
            'instructions' => '',
        ];
    }

    public function removeRxRow(int $index): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403);
        }

        if (count($this->rxItems) <= 1) {
            return;
        }

        unset($this->rxItems[$index]);
        $this->rxItems = array_values($this->rxItems);
    }

    public function editPrescription(int $prescriptionId): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Clinical records are restricted to the treating doctor.');
        }

        $rx = Prescription::where('id', $prescriptionId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->editingPrescriptionId = $rx->id;
        $this->rxConsultationId = $rx->consultation_id;
        $this->rxNotes = $rx->notes ?? '';
        $this->rxItems = collect($rx->items ?? [])->map(fn ($item) => [
            'medicine' => $item['medicine'] ?? '',
            'potency' => $item['potency'] ?? '',
            'dosage' => $item['dosage'] ?? '',
            'frequency' => $item['frequency'] ?? '',
            'duration' => $item['duration'] ?? '',
            'instructions' => $item['instructions'] ?? '',
        ])->values()->all();

        if (empty($this->rxItems)) {
            $this->rxItems = [[
                'medicine' => '',
                'potency' => '',
                'dosage' => '',
                'frequency' => '',
                'duration' => '',
                'instructions' => '',
            ]];
        }
    }

    public function cancelEditPrescription(): void
    {
        $this->editingPrescriptionId = null;
        $this->rxNotes = '';
        $this->rxItems = [[
            'medicine' => '',
            'potency' => '',
            'dosage' => '',
            'frequency' => '',
            'duration' => '',
            'instructions' => '',
        ]];
    }

    public function savePrescription(): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Clinical records are restricted to the treating doctor.');
        }

        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Your directory application must be approved before issuing prescriptions.';
            return;
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'clinical_records')) {
            $this->errorMessage = 'An active subscription is required to create prescriptions. Please renew your plan.';
            return;
        }

        if (!$this->selectedPatientAppointmentId && !$this->editingPrescriptionId) {
            return;
        }

        // Backward compatibility: if single-item legacy properties are populated and rxItems first row is empty
        $hasRxItemsInput = collect($this->rxItems)->contains(fn ($r) => trim((string) ($r['medicine'] ?? '')) !== '');
        if (!$hasRxItemsInput && trim($this->rxMedicine) !== '') {
            $this->rxItems = [[
                'medicine' => $this->rxMedicine,
                'potency' => $this->rxPotency,
                'dosage' => $this->rxDosage,
                'frequency' => '',
                'duration' => '',
                'instructions' => $this->rxInstructions,
            ]];
        }

        $validated = $this->validate([
            'rxItems' => 'required|array|min:1',
            'rxItems.*.medicine' => 'required|string|min:2|max:150',
            'rxItems.*.potency' => 'nullable|string|max:80',
            'rxItems.*.dosage' => 'required|string|min:1|max:200',
            'rxItems.*.frequency' => 'nullable|string|max:120',
            'rxItems.*.duration' => 'nullable|string|max:120',
            'rxItems.*.instructions' => 'nullable|string|max:300',
            'rxNotes' => 'nullable|string|max:1000',
        ]);

        $normalizedItems = collect($validated['rxItems'])->map(fn ($row) => [
            'medicine' => trim($row['medicine']),
            'potency' => trim($row['potency'] ?? ''),
            'dosage' => trim($row['dosage']),
            'frequency' => trim($row['frequency'] ?? ''),
            'duration' => trim($row['duration'] ?? ''),
            'instructions' => trim($row['instructions'] ?? ''),
        ])->values()->all();

        if ($this->editingPrescriptionId) {
            $existing = Prescription::where('id', $this->editingPrescriptionId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();

            DB::transaction(function () use ($existing, $normalizedItems, $validated) {
                $existing->update([
                    'items' => $normalizedItems,
                    'notes' => !empty($validated['rxNotes']) ? trim($validated['rxNotes']) : null,
                ]);

                ClinicalAuditLog::create([
                    'doctor_id' => $this->doctor->id,
                    'actor_user_id' => Auth::id(),
                    'record_type' => 'prescription',
                    'record_id' => $existing->id,
                    'action' => 'updated',
                    'summary' => 'Updated prescription #' . $existing->id . ' (' . count($normalizedItems) . ' remedies)',
                ]);
            });

            $this->cancelEditPrescription();
            $this->errorMessage = '';
            $this->flashMessage = 'Prescription updated.';
            return;
        }

        $appointment = Appointment::where('id', $this->selectedPatientAppointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($this->rxConsultationId) {
            Consultation::where('id', $this->rxConsultationId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();
        }

        DB::transaction(function () use ($validated, $normalizedItems, $appointment) {
            $prescription = Prescription::create([
                'consultation_id' => $this->rxConsultationId,
                'doctor_id' => $this->doctor->id,
                'patient_user_id' => $appointment->user_id,
                'patient_name' => $appointment->patient_name,
                'prescription_date' => now(config('app.timezone', 'UTC'))->toDateString(),
                'items' => $normalizedItems,
                'notes' => !empty($validated['rxNotes']) ? trim($validated['rxNotes']) : null,
            ]);

            ClinicalAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'prescription',
                'record_id' => $prescription->id,
                'action' => 'created',
                'summary' => 'Issued prescription #' . $prescription->id . ' (' . count($normalizedItems) . ' remedies) for ' . $appointment->patient_name,
            ]);
        });

        if (!empty($appointment->patient_email) && PlatformSetting::isEnabled('notify_appointment_status')) {
            try {
                Mail::to($appointment->patient_email)->send(new ClinicalUpdateMail(
                    $this->doctor,
                    $appointment->patient_name,
                    'prescription'
                ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->reset(['rxMedicine', 'rxPotency', 'rxDosage', 'rxInstructions', 'rxNotes']);
        $this->rxItems = [[
            'medicine' => '',
            'potency' => '',
            'dosage' => '',
            'frequency' => '',
            'duration' => '',
            'instructions' => '',
        ]];
        $this->errorMessage = '';
        $this->flashMessage = 'Prescription saved and linked to patient record.';
    }

    public function updatedPayAppointmentId($value): void
    {
        if ($value) {
            $this->prefillPaymentFromAppointment((int) $value);
        }
    }

    public function prefillPaymentFromAppointment(int $appointmentId): void
    {
        $appointment = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id)
            ->first();

        if (!$appointment) {
            return;
        }

        $this->payAppointmentId = $appointment->id;
        $this->payPatientUserId = $appointment->user_id;
        $this->payPatientName = $appointment->patient_name;
        if ($this->payTotalFee === '' && $this->doctor->consultation_fee !== null) {
            $this->payTotalFee = (string) $this->doctor->consultation_fee;
        }
    }

    public function recordClinicPayment(): void
    {
        if (!$this->canDo('record_payment')) {
            abort(403, 'Payment recording is not enabled for your account.');
        }

        $this->errorMessage = '';

        $validated = $this->validate([
            'payAppointmentId' => 'nullable|integer',
            'payPatientName' => 'required_without:payAppointmentId|string|max:150',
            'payTotalFee' => 'required|numeric|min:1|max:999999',
            'payAmountPaid' => 'required|numeric|min:0|max:999999',
            'payMethod' => 'required|in:' . implode(',', ClinicPayment::METHODS),
            'payTransactionRef' => 'nullable|string|max:120',
            'payDate' => 'required|date',
            'payNotes' => 'nullable|string|max:500',
        ]);

        $totalFee = round((float) $validated['payTotalFee'], 2);
        $amountPaid = round((float) $validated['payAmountPaid'], 2);

        if ($amountPaid > $totalFee) {
            $this->addError('payAmountPaid', 'Amount paid cannot exceed the total consultation fee.');
            return;
        }

        $appointment = null;
        if (!empty($validated['payAppointmentId'])) {
            $appointment = Appointment::where('id', (int) $validated['payAppointmentId'])
                ->where('doctor_id', $this->doctor->id)
                ->first();
            if (!$appointment) {
                $this->addError('payAppointmentId', 'Selected appointment does not belong to your clinic.');
                return;
            }
        }

        $patientUserId = $appointment?->user_id ?? $this->payPatientUserId;
        $patientName = $appointment?->patient_name ?: trim($validated['payPatientName']);
        if ($patientName === '') {
            $this->addError('payPatientName', 'Patient name is required.');
            return;
        }

        $remainingBalance = round(max(0, $totalFee - $amountPaid), 2);
        $status = ClinicPayment::resolveStatus($totalFee, $amountPaid);

        $payment = \Illuminate\Support\Facades\DB::transaction(function () use (
            $appointment,
            $patientUserId,
            $patientName,
            $totalFee,
            $amountPaid,
            $remainingBalance,
            $status,
            $validated
        ) {
            $payment = ClinicPayment::create([
                'doctor_id' => $this->doctor->id,
                'patient_user_id' => $patientUserId,
                'appointment_id' => $appointment?->id,
                'patient_name' => $patientName,
                'receipt_number' => ClinicPayment::generateReceiptNumber(),
                'total_fee' => $totalFee,
                'amount_paid' => $amountPaid,
                'remaining_balance' => $remainingBalance,
                'status' => $status,
                'payment_method' => $validated['payMethod'],
                'transaction_reference' => $validated['payTransactionRef'] ?: null,
                'payment_date' => $validated['payDate'],
                'notes' => $validated['payNotes'] ?: null,
            ]);

            ClinicFinanceAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'clinic_payment',
                'record_id' => $payment->id,
                'action' => 'created',
                'summary' => "Receipt {$payment->receipt_number}: Fee PKR {$totalFee}, Paid PKR {$amountPaid}, Status {$status}",
            ]);

            return $payment;
        });

        $this->reset(['payAppointmentId', 'payPatientUserId', 'payPatientName', 'payAmountPaid', 'payTransactionRef', 'payNotes']);
        $this->payMethod = 'Cash';
        $this->payDate = now(config('app.timezone', 'UTC'))->format('Y-m-d');
        $this->flashMessage = "Payment recorded (Receipt {$payment->receipt_number}).";
    }

    public function openInstallmentForm(int $paymentId): void
    {
        $payment = ClinicPayment::where('id', $paymentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->installmentPaymentId = $payment->id;
        $this->installmentAmount = (string) $payment->remaining_balance;
        $this->installmentMethod = $payment->payment_method;
    }

    public function addPaymentInstallment(?int $paymentId = null, ?float $amount = null, ?string $method = null): void
    {
        if (!$this->canDo('record_payment')) {
            abort(403, 'Payment recording is not enabled for your account.');
        }

        $this->errorMessage = '';
        $targetId = $paymentId ?? $this->installmentPaymentId;
        $rawAmount = $amount ?? $this->installmentAmount;
        $rawMethod = $method ?? $this->installmentMethod;

        if (!$targetId) {
            return;
        }

        $payment = ClinicPayment::where('id', $targetId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($payment->status === 'refunded') {
            $this->errorMessage = 'Cannot add payment to a refunded record.';
            return;
        }

        $addAmount = round((float) $rawAmount, 2);
        if ($addAmount <= 0) {
            $this->addError('installmentAmount', 'Additional payment must be greater than zero.');
            return;
        }

        if ($addAmount > (float) $payment->remaining_balance) {
            $this->addError('installmentAmount', 'Payment exceeds remaining balance of PKR ' . number_format((float) $payment->remaining_balance, 2) . '.');
            return;
        }

        if (!in_array($rawMethod, ClinicPayment::METHODS, true)) {
            $rawMethod = $payment->payment_method;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($payment, $addAmount, $rawMethod) {
            $locked = ClinicPayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $newPaid = round((float) $locked->amount_paid + $addAmount, 2);
            $newRemaining = round(max(0, (float) $locked->total_fee - $newPaid), 2);
            $newStatus = ClinicPayment::resolveStatus((float) $locked->total_fee, $newPaid);

            $locked->update([
                'amount_paid' => $newPaid,
                'remaining_balance' => $newRemaining,
                'status' => $newStatus,
                'payment_method' => $rawMethod,
            ]);

            ClinicFinanceAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'clinic_payment',
                'record_id' => $locked->id,
                'action' => 'installment_added',
                'summary' => "Added PKR {$addAmount} via {$rawMethod}. Paid: PKR {$newPaid}, Remaining: PKR {$newRemaining}, Status: {$newStatus}",
            ]);
        });

        $this->reset(['installmentPaymentId', 'installmentAmount']);
        $this->flashMessage = 'Payment balance updated.';
    }

    public function refundClinicPayment(int $paymentId): void
    {
        if (!$this->canDo('record_payment')) {
            abort(403, 'Payment recording is not enabled for your account.');
        }

        $payment = ClinicPayment::where('id', $paymentId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($payment->status === 'refunded') {
            return;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($payment) {
            $locked = ClinicPayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $locked->update(['status' => 'refunded']);

            ClinicFinanceAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'clinic_payment',
                'record_id' => $locked->id,
                'action' => 'refunded',
                'summary' => "Receipt {$locked->receipt_number} marked refunded (previously paid PKR {$locked->amount_paid}).",
            ]);
        });

        $this->flashMessage = "Receipt {$payment->receipt_number} marked as refunded.";
    }

    public function saveClinicExpense(): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Only the owning doctor can manage clinic expenses.');
        }

        $this->errorMessage = '';

        $validated = $this->validate([
            'expenseTitle' => 'required|string|min:2|max:160',
            'expenseCategory' => 'required|in:' . implode(',', ClinicExpense::CATEGORIES),
            'expenseAmount' => 'required|numeric|min:1|max:9999999',
            'expenseDate' => 'required|date',
            'expenseMethod' => 'required|in:' . implode(',', ClinicExpense::METHODS),
            'expenseDescription' => 'nullable|string|max:500',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $expense = ClinicExpense::create([
                'doctor_id' => $this->doctor->id,
                'title' => trim($validated['expenseTitle']),
                'category' => $validated['expenseCategory'],
                'amount' => round((float) $validated['expenseAmount'], 2),
                'expense_date' => $validated['expenseDate'],
                'payment_method' => $validated['expenseMethod'],
                'description' => $validated['expenseDescription'] ?: null,
            ]);

            ClinicFinanceAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'clinic_expense',
                'record_id' => $expense->id,
                'action' => 'created',
                'summary' => "{$expense->category}: {$expense->title} (PKR {$expense->amount})",
            ]);
        });

        $this->reset(['expenseTitle', 'expenseAmount', 'expenseDescription']);
        $this->expenseCategory = 'Clinic Rent';
        $this->expenseMethod = 'Cash';
        $this->expenseDate = now(config('app.timezone', 'UTC'))->format('Y-m-d');
        $this->flashMessage = 'Clinic expense recorded.';
    }

    public function deleteClinicExpense(int $expenseId): void
    {
        if (!$this->isOwnerDoctor()) {
            abort(403, 'Only the owning doctor can manage clinic expenses.');
        }

        $expense = ClinicExpense::where('id', $expenseId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        \Illuminate\Support\Facades\DB::transaction(function () use ($expense) {
            ClinicFinanceAuditLog::create([
                'doctor_id' => $this->doctor->id,
                'actor_user_id' => Auth::id(),
                'record_type' => 'clinic_expense',
                'record_id' => $expense->id,
                'action' => 'deleted',
                'summary' => "Removed expense {$expense->title} (PKR {$expense->amount})",
            ]);
            $expense->delete();
        });

        $this->flashMessage = 'Clinic expense removed.';
    }

    public function checkInAppointment(int $appointmentId): void
    {
        if (!$this->canDo('checkin_patient')) {
            abort(403, 'You do not have permission to check in patients.');
        }

        $query = Appointment::where('id', $appointmentId)
            ->where('doctor_id', $this->doctor->id);

        if ($this->staffMember && $this->staffMember->clinic_branch_id) {
            $query->where('clinic_branch_id', $this->staffMember->clinic_branch_id);
        }

        $appointment = $query->firstOrFail();

        if (!in_array($appointment->status, ['requested', 'confirmed'], true)) {
            $this->errorMessage = 'Only requested or confirmed appointments can be checked in.';
            return;
        }

        $appointment->update([
            'status' => 'confirmed',
            'checked_in_at' => now(),
        ]);

        $this->flashMessage = "{$appointment->patient_name} checked in.";
    }

    public function createStaffBooking(): void
    {
        if (!$this->canDo('create_booking')) {
            abort(403, 'You do not have permission to create bookings.');
        }

        if ($this->doctor->application_status !== 'approved') {
            $this->errorMessage = 'Doctor directory application must be approved before creating bookings.';
            return;
        }

        $validated = $this->validate([
            'staffBookPatientName' => 'required|string|min:2|max:120',
            'staffBookPatientPhone' => 'required|string|min:7|max:30',
            'staffBookPatientEmail' => 'nullable|email|max:150',
            'staffBookBranchId' => 'nullable|integer',
            'staffBookDate' => 'required|date|after_or_equal:today',
            'staffBookSlotStart' => 'required|string|max:10',
            'staffBookNotes' => 'nullable|string|max:1000',
        ]);

        $branch = null;
        $branchId = !empty($validated['staffBookBranchId']) ? (int) $validated['staffBookBranchId'] : null;
        if ($this->staffMember && $this->staffMember->clinic_branch_id) {
            $branchId = $this->staffMember->clinic_branch_id;
        }
        if ($branchId !== null) {
            $branch = ClinicBranch::where('id', $branchId)
                ->where('doctor_id', $this->doctor->id)
                ->where('is_active', true)
                ->firstOrFail();
        }

        $slotService = app(AppointmentSlotService::class);
        $slot = $slotService->findAvailableSlot($this->doctor, $validated['staffBookDate'], $validated['staffBookSlotStart'], $branch);

        if (!$slot) {
            $this->errorMessage = 'Selected time slot is not available for booking.';
            return;
        }

        $activeSlotKey = $this->doctor->id . '|' . $validated['staffBookDate'] . '|' . $slot['start'];

        try {
            $appointment = DB::transaction(function () use ($validated, $slot, $activeSlotKey, $branchId, $branch) {
                $lockedDoctor = Doctor::where('id', $this->doctor->id)->lockForUpdate()->firstOrFail();
                if (!app(AppointmentSlotService::class)->findAvailableSlot($lockedDoctor, $validated['staffBookDate'], $slot['start'], $branch)) {
                    return null;
                }

                return Appointment::create([
                    'doctor_id' => $lockedDoctor->id,
                    'clinic_branch_id' => $branchId,
                    'user_id' => null,
                    'patient_name' => trim($validated['staffBookPatientName']),
                    'patient_phone' => trim($validated['staffBookPatientPhone']),
                    'patient_email' => !empty($validated['staffBookPatientEmail']) ? trim($validated['staffBookPatientEmail']) : null,
                    'preferred_date' => $validated['staffBookDate'],
                    'preferred_time' => $slot['label'],
                    'slot_start_time' => $slot['start'],
                    'slot_end_time' => $slot['end'],
                    'active_slot_key' => $activeSlotKey,
                    'notes' => !empty($validated['staffBookNotes']) ? trim($validated['staffBookNotes']) : null,
                    'status' => 'confirmed',
                ]);
            });
        } catch (QueryException) {
            $this->errorMessage = 'This time slot was just reserved. Please select another slot.';
            return;
        }

        if (!$appointment) {
            $this->errorMessage = 'This time slot is no longer available.';
            return;
        }

        $this->reset(['staffBookPatientName', 'staffBookPatientPhone', 'staffBookPatientEmail', 'staffBookSlotStart', 'staffBookNotes']);
        $this->errorMessage = '';
        $this->flashMessage = "Appointment booked for {$appointment->patient_name} on {$appointment->preferred_date->format('M d, Y')} ({$appointment->preferred_time}).";
    }

    public function saveBranch(): void
    {
        if (!$this->canDo('manage_branch')) {
            abort(403, 'You do not have permission to manage clinic branches.');
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'multi_branch')) {
            $this->errorMessage = 'Your current subscription plan does not include Multi-Branch Management. Please upgrade your plan.';
            return;
        }

        $validated = $this->validate([
            'branchName' => 'required|string|min:2|max:150',
            'branchAddress' => 'required|string|min:4|max:255',
            'branchCity' => 'required|string|max:80',
            'branchContact' => 'required|string|min:7|max:40',
            'branchEmail' => 'nullable|email|max:150',
            'branchWorkingDays' => 'required|array|min:1',
            'branchOpeningTime' => 'required|string|max:10',
            'branchClosingTime' => 'required|string|max:10',
            'branchBreakStart' => 'nullable|string|max:10',
            'branchBreakEnd' => 'nullable|string|max:10',
            'branchSlotDuration' => 'required|integer|in:15,20,30,45,60',
            'branchMaxDaily' => 'nullable|integer|min:1|max:200',
            'branchInstructions' => 'nullable|string|max:1000',
            'branchDescription' => 'nullable|string|max:1000',
        ]);

        if ($validated['branchOpeningTime'] >= $validated['branchClosingTime']) {
            $this->addError('branchClosingTime', 'Closing time must be after opening time.');
            return;
        }

        $payload = [
            'doctor_id' => $this->doctor->id,
            'name' => trim($validated['branchName']),
            'address' => trim($validated['branchAddress']),
            'city' => trim($validated['branchCity']),
            'contact_number' => trim($validated['branchContact']),
            'email' => !empty($validated['branchEmail']) ? trim($validated['branchEmail']) : null,
            'working_days' => array_values($validated['branchWorkingDays']),
            'opening_time' => $validated['branchOpeningTime'],
            'closing_time' => $validated['branchClosingTime'],
            'break_start' => $validated['branchBreakStart'] ?: null,
            'break_end' => $validated['branchBreakEnd'] ?: null,
            'slot_duration_minutes' => (int) $validated['branchSlotDuration'],
            'max_daily_appointments' => !empty($validated['branchMaxDaily']) ? (int) $validated['branchMaxDaily'] : null,
            'booking_instructions' => !empty($validated['branchInstructions']) ? trim($validated['branchInstructions']) : null,
            'description' => !empty($validated['branchDescription']) ? trim($validated['branchDescription']) : null,
        ];

        if ($this->editingBranchId) {
            if ($this->staffMember && $this->staffMember->clinic_branch_id && $this->staffMember->clinic_branch_id !== $this->editingBranchId) {
                abort(403, 'You may only edit your assigned branch.');
            }
            $branch = ClinicBranch::where('id', $this->editingBranchId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();
            $branch->update($payload);
            $this->flashMessage = "Branch '{$branch->name}' updated.";
        } else {
            if ($this->staffMember && $this->staffMember->clinic_branch_id) {
                abort(403, 'Branch-scoped staff cannot create new branches.');
            }
            $branch = ClinicBranch::create($payload + ['is_active' => true]);
            $this->flashMessage = "Branch '{$branch->name}' created.";
        }

        $this->resetBranchForm();
    }

    public function editBranch(int $branchId): void
    {
        if (!$this->canDo('manage_branch')) {
            abort(403);
        }

        $branch = ClinicBranch::where('id', $branchId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        if ($this->staffMember && $this->staffMember->clinic_branch_id && $this->staffMember->clinic_branch_id !== $branch->id) {
            abort(403);
        }

        $this->editingBranchId = $branch->id;
        $this->branchName = $branch->name;
        $this->branchAddress = $branch->address;
        $this->branchCity = $branch->city;
        $this->branchContact = $branch->contact_number;
        $this->branchEmail = $branch->email ?? '';
        $this->branchWorkingDays = $branch->working_days ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $this->branchOpeningTime = $branch->opening_time ?? '09:00';
        $this->branchClosingTime = $branch->closing_time ?? '17:00';
        $this->branchBreakStart = $branch->break_start ?? '';
        $this->branchBreakEnd = $branch->break_end ?? '';
        $this->branchSlotDuration = (int) ($branch->slot_duration_minutes ?: 30);
        $this->branchMaxDaily = $branch->max_daily_appointments !== null ? (string) $branch->max_daily_appointments : '';
        $this->branchInstructions = $branch->booking_instructions ?? '';
        $this->branchDescription = $branch->description ?? '';
    }

    public function resetBranchForm(): void
    {
        $this->editingBranchId = null;
        $this->reset(['branchName', 'branchAddress', 'branchContact', 'branchEmail', 'branchBreakStart', 'branchBreakEnd', 'branchMaxDaily', 'branchInstructions', 'branchDescription']);
        $this->branchCity = $this->doctor->city ?? 'Karachi';
        $this->branchWorkingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $this->branchOpeningTime = '09:00';
        $this->branchClosingTime = '17:00';
        $this->branchSlotDuration = 30;
    }

    public function toggleBranchStatus(int $branchId): void
    {
        if (!$this->canDo('manage_branch')) {
            abort(403);
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'multi_branch')) {
            $this->errorMessage = 'Your current subscription plan does not include Multi-Branch Management.';
            return;
        }

        $branch = ClinicBranch::where('id', $branchId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $branch->update(['is_active' => !$branch->is_active]);
        $this->flashMessage = "Branch '{$branch->name}' is now " . ($branch->is_active ? 'active' : 'inactive') . '.';
    }

    public function updatedStaffRole($value): void
    {
        if (!$this->editingStaffId) {
            $this->staffPermissions = ClinicStaff::DEFAULT_PERMISSIONS[$value] ?? ['view_schedule'];
        }
    }

    public function saveStaff(): void
    {
        if (!$this->canDo('manage_staff')) {
            abort(403, 'You do not have permission to manage clinic staff.');
        }

        if (!app(SubscriptionService::class)->canAccessFeature($this->doctor, 'clinic_staff')) {
            $this->errorMessage = 'Your current subscription plan does not include Clinic Staff Management. Please upgrade your plan.';
            return;
        }

        $allowedPerms = array_keys(ClinicStaff::AVAILABLE_PERMISSIONS);
        $cleanPerms = array_values(array_intersect($this->staffPermissions, $allowedPerms));

        $rules = [
            'staffName' => 'required|string|min:2|max:120',
            'staffEmail' => 'required|email|max:150',
            'staffRole' => 'required|in:' . implode(',', array_keys(ClinicStaff::ROLES)),
            'staffBranchId' => 'nullable|integer',
        ];
        if (!$this->editingStaffId) {
            $rules['staffPassword'] = 'required|string|min:8|max:100';
        } else {
            $rules['staffPassword'] = 'nullable|string|min:8|max:100';
        }

        $validated = $this->validate($rules);

        $branchId = !empty($validated['staffBranchId']) ? (int) $validated['staffBranchId'] : null;
        if ($branchId !== null) {
            ClinicBranch::where('id', $branchId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();
        }

        if ($this->editingStaffId) {
            $staff = ClinicStaff::with('user')
                ->where('id', $this->editingStaffId)
                ->where('doctor_id', $this->doctor->id)
                ->firstOrFail();

            $emailTaken = User::where('email', trim($validated['staffEmail']))
                ->where('id', '!=', $staff->user_id)
                ->exists();
            if ($emailTaken) {
                $this->addError('staffEmail', 'This email is already in use.');
                return;
            }

            DB::transaction(function () use ($staff, $validated, $branchId, $cleanPerms) {
                $userUpdates = [
                    'name' => trim($validated['staffName']),
                    'email' => trim($validated['staffEmail']),
                ];
                if (!empty($validated['staffPassword'])) {
                    $userUpdates['password'] = Hash::make($validated['staffPassword']);
                }
                $staff->user->update($userUpdates);

                $staff->update([
                    'clinic_branch_id' => $branchId,
                    'staff_role' => $validated['staffRole'],
                    'permissions' => $cleanPerms,
                ]);
            });

            $this->flashMessage = "Staff member '{$validated['staffName']}' updated.";
        } else {
            if (User::where('email', trim($validated['staffEmail']))->exists()) {
                $this->addError('staffEmail', 'This email is already registered.');
                return;
            }

            DB::transaction(function () use ($validated, $branchId, $cleanPerms) {
                $user = User::create([
                    'name' => trim($validated['staffName']),
                    'email' => trim($validated['staffEmail']),
                    'password' => Hash::make($validated['staffPassword']),
                    'role' => 'staff',
                    'is_suspended' => false,
                ]);

                ClinicStaff::create([
                    'doctor_id' => $this->doctor->id,
                    'user_id' => $user->id,
                    'clinic_branch_id' => $branchId,
                    'staff_role' => $validated['staffRole'],
                    'permissions' => $cleanPerms,
                    'is_active' => true,
                ]);
            });

            $this->flashMessage = "Staff account created for {$validated['staffName']}.";
        }

        $this->resetStaffForm();
    }

    public function editStaff(int $staffId): void
    {
        if (!$this->canDo('manage_staff')) {
            abort(403);
        }

        $staff = ClinicStaff::with('user')
            ->where('id', $staffId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $this->editingStaffId = $staff->id;
        $this->staffName = $staff->user->name;
        $this->staffEmail = $staff->user->email;
        $this->staffPassword = '';
        $this->staffRole = $staff->staff_role;
        $this->staffBranchId = $staff->clinic_branch_id ? (string) $staff->clinic_branch_id : '';
        $this->staffPermissions = is_array($staff->permissions)
            ? $staff->permissions
            : (ClinicStaff::DEFAULT_PERMISSIONS[$staff->staff_role] ?? []);
    }

    public function resetStaffForm(): void
    {
        $this->editingStaffId = null;
        $this->reset(['staffName', 'staffEmail', 'staffPassword', 'staffBranchId']);
        $this->staffRole = 'receptionist';
        $this->staffPermissions = ClinicStaff::DEFAULT_PERMISSIONS['receptionist'];
    }

    public function toggleStaffStatus(int $staffId): void
    {
        if (!$this->canDo('manage_staff')) {
            abort(403);
        }

        $staff = ClinicStaff::with('user')
            ->where('id', $staffId)
            ->where('doctor_id', $this->doctor->id)
            ->firstOrFail();

        $newActive = !$staff->is_active;

        DB::transaction(function () use ($staff, $newActive) {
            $staff->update(['is_active' => $newActive]);
            $staff->user->update(['is_suspended' => !$newActive]);
        });

        $this->flashMessage = "Staff member '{$staff->user->name}' is now " . ($newActive ? 'active' : 'suspended') . '.';
    }

    public function saveClinicSettings(): void
    {
        if (!$this->isOwnerDoctor() && !$this->canDo('manage_branch')) {
            abort(403, 'You do not have permission to update clinic settings.');
        }

        $validated = $this->validate([
            'clinicSlotDuration' => 'required|integer|in:15,20,30,45,60',
            'clinicBreakStart' => 'nullable|string|max:10',
            'clinicBreakEnd' => 'nullable|string|max:10',
            'clinicMaxDaily' => 'nullable|integer|min:1|max:200',
            'clinicBookingInstructions' => 'nullable|string|max:1500',
            'phone' => 'required|string|min:7|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'clinic_address' => 'required|string|min:5|max:255',
        ]);

        $this->doctor->update([
            'default_slot_duration' => (int) $validated['clinicSlotDuration'],
            'break_start' => $validated['clinicBreakStart'] ?: null,
            'break_end' => $validated['clinicBreakEnd'] ?: null,
            'max_daily_appointments' => !empty($validated['clinicMaxDaily']) ? (int) $validated['clinicMaxDaily'] : null,
            'booking_instructions' => !empty($validated['clinicBookingInstructions']) ? trim($validated['clinicBookingInstructions']) : null,
            'phone' => trim($validated['phone']),
            'whatsapp' => !empty($validated['whatsapp']) ? trim($validated['whatsapp']) : null,
            'clinic_address' => trim($validated['clinic_address']),
        ]);

        $this->doctor->refresh();
        $this->flashMessage = 'Clinic settings updated.';
    }

    public function reopenOnboarding(): void
    {
        $this->doctor->update(['onboarding_dismissed' => false]);
        $this->doctor->refresh();
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('doctor.login', navigate: false);
    }

    public function render()
    {
        $tz = config('app.timezone', 'UTC');
        $today = Carbon::now($tz)->toDateString();

        $apptQuery = $this->doctor->appointments();

        match ($this->scheduleView) {
            'today' => $apptQuery->whereDate('preferred_date', $today),
            'daily' => $apptQuery->whereDate('preferred_date', $this->scheduleDate ?: $today),
            'weekly' => $apptQuery->whereBetween('preferred_date', [
                Carbon::parse($this->scheduleDate ?: $today, $tz)->startOfWeek()->toDateString(),
                Carbon::parse($this->scheduleDate ?: $today, $tz)->endOfWeek()->toDateString(),
            ]),
            'upcoming' => $apptQuery->whereDate('preferred_date', '>=', $today)->where('status', '!=', 'cancelled'),
            default => null,
        };

        $appointments = $apptQuery->orderBy('preferred_date')->orderBy('slot_start_time')->get();
        $todayCount = $this->doctor->appointments()->whereDate('preferred_date', $today)->where('status', '!=', 'cancelled')->count();

        $availabilities = $this->doctor->availabilities()->orderBy('day_of_week')->orderBy('start_time')->get();
        $unavailabilities = $this->doctor->unavailabilities()->orderBy('unavailable_date')->get();
        $documents = $this->doctor->verificationDocuments()->latest()->get();
        $approvedReviews = DoctorReview::with('patient')
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'approved')
            ->latest()
            ->get();
        $totalReviews = $approvedReviews->count();
        $averageRating = $totalReviews > 0 ? round((float) $approvedReviews->avg('rating'), 1) : 0.0;
        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $cnt = $approvedReviews->where('rating', $star)->count();
            $ratingDistribution[$star] = [
                'count' => $cnt,
                'percent' => $totalReviews > 0 ? (int) round(($cnt / $totalReviews) * 100) : 0,
            ];
        }
        $subService = app(SubscriptionService::class);
        $currentSubscription = $subService->getCurrentSubscription($this->doctor);
        $availablePlans = SubscriptionPlan::where('status', 'active')->orderBy('price_pkr')->get();
        $paymentMethods = PaymentMethod::where('is_active', true)->orderBy('id')->get();
        $paymentHistory = $this->doctor->subscriptionPayments()->with('plan')->latest()->get();
        $canCustomAvailability = $subService->canAccessFeature($this->doctor, 'custom_availability');
        $canManageAppointments = $subService->canAccessFeature($this->doctor, 'appointment_management');
        $canReviewsInsights = $subService->canAccessFeature($this->doctor, 'reviews_insights');
        $canClinicalRecords = $subService->canAccessFeature($this->doctor, 'clinical_records');

        // Doctor's own patients derived from legitimate appointments
        $patientRecordsQuery = $this->doctor->appointments()
            ->selectRaw('MAX(id) as latest_appointment_id, patient_name, patient_phone, MAX(patient_email) as patient_email, MAX(user_id) as user_id, COUNT(*) as visits_count, MAX(preferred_date) as last_visit_date')
            ->groupBy('patient_name', 'patient_phone');

        if ($this->patientSearch !== '') {
            $term = '%' . trim($this->patientSearch) . '%';
            $patientRecordsQuery->having('patient_name', 'like', $term)
                ->orHaving('patient_phone', 'like', $term);
        }

        $doctorPatients = $patientRecordsQuery->orderByDesc('last_visit_date')->get();

        $selectedPatientAppointment = $this->selectedPatientAppointmentId
            ? Appointment::where('id', $this->selectedPatientAppointmentId)->where('doctor_id', $this->doctor->id)->first()
            : null;

        $selectedPatientAppointments = collect();
        $selectedPatientConsultations = collect();
        $selectedPatientPrescriptions = collect();

        if ($selectedPatientAppointment) {
            $selectedPatientAppointments = $this->doctor->appointments()
                ->where(function ($q) use ($selectedPatientAppointment) {
                    if ($selectedPatientAppointment->user_id) {
                        $q->where('user_id', $selectedPatientAppointment->user_id);
                    } else {
                        $q->where('patient_name', $selectedPatientAppointment->patient_name)
                          ->where('patient_phone', $selectedPatientAppointment->patient_phone);
                    }
                })
                ->orderByDesc('preferred_date')
                ->get();

            $selectedPatientConsultations = Consultation::with('followUpAppointment')
                ->where('doctor_id', $this->doctor->id)
                ->where(function ($q) use ($selectedPatientAppointment) {
                    if ($selectedPatientAppointment->user_id) {
                        $q->where('patient_user_id', $selectedPatientAppointment->user_id);
                    } else {
                        $q->where('patient_name', $selectedPatientAppointment->patient_name)
                          ->where('patient_phone', $selectedPatientAppointment->patient_phone);
                    }
                })
                ->orderByDesc('consultation_date')
                ->get();

            $selectedPatientPrescriptions = Prescription::where('doctor_id', $this->doctor->id)
                ->where(function ($q) use ($selectedPatientAppointment) {
                    if ($selectedPatientAppointment->user_id) {
                        $q->where('patient_user_id', $selectedPatientAppointment->user_id);
                    } else {
                        $q->where('patient_name', $selectedPatientAppointment->patient_name);
                    }
                })
                ->orderByDesc('prescription_date')
                ->get();
        }

        $upcomingFollowUps = Consultation::where('doctor_id', $this->doctor->id)
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '>=', $today)
            ->orderBy('follow_up_date')
            ->get();

        $overdueFollowUps = Consultation::where('doctor_id', $this->doctor->id)
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '<', $today)
            ->whereNull('follow_up_appointment_id')
            ->orderBy('follow_up_date')
            ->get();

        if ($this->selectedPaymentMethod === '' && $paymentMethods->isNotEmpty()) {
            $this->selectedPaymentMethod = $paymentMethods->first()->name;
        }
        if ($this->selectedPlanId === null && $availablePlans->isNotEmpty()) {
            $this->selectedPlanId = $availablePlans->first()->id;
        }

        $onboardingSteps = [
            [
                'key' => 'profile',
                'label' => 'Complete Practice Profile (Bio & Fee)',
                'done' => !empty($this->doctor->bio) && $this->doctor->consultation_fee !== null,
                'tab' => 'profile',
            ],
            [
                'key' => 'nch',
                'label' => 'Submit NCH Verification Documents',
                'done' => $this->doctor->nch_verification_status !== 'unverified' || $documents->isNotEmpty(),
                'tab' => 'verification',
            ],
            [
                'key' => 'availability',
                'label' => 'Configure Weekly Availability',
                'done' => $availabilities->isNotEmpty(),
                'tab' => 'availability',
            ],
            [
                'key' => 'subscription',
                'label' => 'Review Subscription Plan',
                'done' => $this->doctor->subscriptions()->exists(),
                'tab' => 'subscription',
            ],
        ];
        $optionalSetupSteps = [
            [
                'key' => 'clinic',
                'label' => 'Confirm Clinic Details & Settings',
                'done' => !empty($this->doctor->clinic_address) && !empty($this->doctor->phone),
                'tab' => 'settings',
            ],
            [
                'key' => 'branch',
                'label' => 'Set Up Clinic Branch (Optional)',
                'done' => $this->doctor->branches()->exists(),
                'tab' => 'branches',
            ],
        ];
        $completedSteps = collect($onboardingSteps)->where('done', true)->count();
        $onboardingProgress = (int) round(($completedSteps / count($onboardingSteps)) * 100);

        if ($onboardingProgress === 100 && $this->doctor->onboarding_completed_at === null) {
            $this->doctor->update(['onboarding_completed_at' => now()]);
        }

        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala'];

        // Clinic Finance Summary (Doctor Dashboard KPIs)
        $nowTz = Carbon::now($tz);
        $monthStart = $nowTz->copy()->startOfMonth()->toDateString();
        $monthEnd = $nowTz->copy()->endOfMonth()->toDateString();

        $todayCollections = (float) ClinicPayment::where('doctor_id', $this->doctor->id)
            ->where('status', '!=', 'refunded')
            ->whereDate('payment_date', $today)
            ->sum('amount_paid');

        $monthCollections = (float) ClinicPayment::where('doctor_id', $this->doctor->id)
            ->where('status', '!=', 'refunded')
            ->whereDate('payment_date', '>=', $monthStart)
            ->whereDate('payment_date', '<=', $monthEnd)
            ->sum('amount_paid');

        $pendingBalances = (float) ClinicPayment::where('doctor_id', $this->doctor->id)
            ->whereIn('status', ['pending', 'partially_paid'])
            ->sum('remaining_balance');

        $monthExpenses = (float) ClinicExpense::where('doctor_id', $this->doctor->id)
            ->whereDate('expense_date', '>=', $monthStart)
            ->whereDate('expense_date', '<=', $monthEnd)
            ->sum('amount');

        $financeSummary = [
            'today_collections' => round($todayCollections, 2),
            'month_collections' => round($monthCollections, 2),
            'pending_balances' => round($pendingBalances, 2),
            'month_expenses' => round($monthExpenses, 2),
            'net_month_income' => round($monthCollections - $monthExpenses, 2),
        ];

        // Filtered Clinic Payments
        $clinicPaymentsQuery = ClinicPayment::with('appointment')
            ->where('doctor_id', $this->doctor->id);

        if ($this->financeSearch !== '') {
            $term = '%' . trim($this->financeSearch) . '%';
            $clinicPaymentsQuery->where(function ($q) use ($term) {
                $q->where('patient_name', 'like', $term)
                    ->orWhere('receipt_number', 'like', $term)
                    ->orWhere('transaction_reference', 'like', $term);
            });
        }
        if ($this->financeStatusFilter !== '') {
            $clinicPaymentsQuery->where('status', $this->financeStatusFilter);
        }
        if ($this->financeMethodFilter !== '') {
            $clinicPaymentsQuery->where('payment_method', $this->financeMethodFilter);
        }
        if ($this->financeDateFilter !== '') {
            $clinicPaymentsQuery->whereDate('payment_date', $this->financeDateFilter);
        }

        $clinicPayments = $clinicPaymentsQuery
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $clinicExpenses = ClinicExpense::where('doctor_id', $this->doctor->id)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->limit(40)
            ->get();

        // Financial Report (daily, weekly, monthly, custom)
        [$reportStart, $reportEnd] = match ($this->reportPeriod) {
            'daily' => [$today, $today],
            'weekly' => [$nowTz->copy()->startOfWeek()->toDateString(), $nowTz->copy()->endOfWeek()->toDateString()],
            'custom' => [
                $this->reportFromDate ?: $monthStart,
                $this->reportToDate ?: $today,
            ],
            default => [$monthStart, $monthEnd],
        };

        if ($reportStart > $reportEnd) {
            [$reportStart, $reportEnd] = [$reportEnd, $reportStart];
        }

        $reportPayments = ClinicPayment::where('doctor_id', $this->doctor->id)
            ->whereDate('payment_date', '>=', $reportStart)
            ->whereDate('payment_date', '<=', $reportEnd)
            ->get();

        $nonRefundedReportPayments = $reportPayments->where('status', '!=', 'refunded');
        $reportTotalFees = round((float) $nonRefundedReportPayments->sum('total_fee'), 2);
        $reportAmountReceived = round((float) $nonRefundedReportPayments->sum('amount_paid'), 2);
        $reportOutstanding = round((float) $nonRefundedReportPayments->whereIn('status', ['pending', 'partially_paid'])->sum('remaining_balance'), 2);
        $reportExpenses = round((float) ClinicExpense::where('doctor_id', $this->doctor->id)
            ->whereDate('expense_date', '>=', $reportStart)
            ->whereDate('expense_date', '<=', $reportEnd)
            ->sum('amount'), 2);

        $financeReport = [
            'start_date' => $reportStart,
            'end_date' => $reportEnd,
            'total_consultation_fees' => $reportTotalFees,
            'total_amount_received' => $reportAmountReceived,
            'outstanding_balances' => $reportOutstanding,
            'total_expenses' => $reportExpenses,
            'net_clinic_income' => round($reportAmountReceived - $reportExpenses, 2),
            'paid_consultations_count' => $reportPayments->where('status', 'paid')->count(),
            'pending_payments_count' => $reportPayments->whereIn('status', ['pending', 'partially_paid'])->count(),
        ];

        $doctorAppointmentsForBilling = $this->doctor->appointments()
            ->whereIn('status', ['requested', 'confirmed', 'completed'])
            ->orderByDesc('preferred_date')
            ->limit(30)
            ->get();

        $isOwnerDoctor = $this->isOwnerDoctor();
        $subscriptionService = app(SubscriptionService::class);
        $canMultiBranch = $subscriptionService->canAccessFeature($this->doctor, 'multi_branch');
        $canClinicStaff = $subscriptionService->canAccessFeature($this->doctor, 'clinic_staff');

        $branches = ClinicBranch::where('doctor_id', $this->doctor->id)
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $staffMembers = ($isOwnerDoctor || $this->canDo('manage_staff'))
            ? ClinicStaff::with(['user', 'branch'])
                ->where('doctor_id', $this->doctor->id)
                ->orderByDesc('id')
                ->get()
            : collect();

        // Daily Practice Dashboard
        $dailyTargetDate = $this->dailyDateFilter ?: $today;
        $dailyApptQuery = $this->doctor->appointments()
            ->with('branch')
            ->whereDate('preferred_date', $dailyTargetDate);

        $effectiveBranchFilter = ($this->staffMember && $this->staffMember->clinic_branch_id)
            ? (string) $this->staffMember->clinic_branch_id
            : $this->dailyBranchFilter;

        if ($effectiveBranchFilter !== '') {
            $dailyApptQuery->where('clinic_branch_id', (int) $effectiveBranchFilter);
        }

        $dailyAppointments = $dailyApptQuery->orderBy('slot_start_time')->get();

        $dailyStats = [
            'todays_appointments' => $dailyAppointments->count(),
            'waiting_patients' => $dailyAppointments->where('status', 'confirmed')->whereNull('checked_in_at')->count(),
            'checked_in_patients' => $dailyAppointments->whereNotNull('checked_in_at')->where('status', '!=', 'completed')->count(),
            'completed_consultations' => $dailyAppointments->where('status', 'completed')->count(),
            'cancelled_appointments' => $dailyAppointments->where('status', 'cancelled')->count(),
            'upcoming_follow_ups' => $upcomingFollowUps->count(),
            'todays_collections' => round((float) ClinicPayment::where('doctor_id', $this->doctor->id)
                ->where('status', '!=', 'refunded')
                ->whereDate('payment_date', $dailyTargetDate)
                ->sum('amount_paid'), 2),
            'pending_patient_payments' => $financeSummary['pending_balances'],
        ];

        $staffBookBranchId = ($this->staffMember && $this->staffMember->clinic_branch_id)
            ? $this->staffMember->clinic_branch_id
            : ($this->staffBookBranchId !== '' ? (int) $this->staffBookBranchId : null);
        $staffBookBranch = $staffBookBranchId
            ? $branches->where('id', $staffBookBranchId)->where('is_active', true)->first()
            : null;

        $staffBookAvailableSlots = ($this->canDo('create_booking') && $this->staffBookDate !== '')
            ? (app(AppointmentSlotService::class)->getSlotsForDate($this->doctor, $this->staffBookDate, $staffBookBranch)['available'] ?? [])
            : [];

        // Chronological Patient Visit Timeline (strictly owner doctor only)
        $patientVisitTimeline = collect();
        if ($isOwnerDoctor && $selectedPatientAppointment) {
            foreach ($selectedPatientAppointments as $sa) {
                $patientVisitTimeline->push([
                    'date' => $sa->preferred_date?->format('Y-m-d') ?? '',
                    'type' => 'Appointment',
                    'title' => 'Appointment (' . ucfirst($sa->status) . ')' . ($sa->branch ? ' — ' . $sa->branch->name : ''),
                    'detail' => trim(($sa->preferred_time ?? '') . ($sa->checked_in_at ? ' • Checked in ' . $sa->checked_in_at->format('h:i A') : '')),
                ]);
            }
            foreach ($selectedPatientConsultations as $sc) {
                $patientVisitTimeline->push([
                    'date' => $sc->consultation_date?->format('Y-m-d') ?? '',
                    'type' => 'Consultation',
                    'title' => 'Consultation #' . $sc->id,
                    'detail' => \Illuminate\Support\Str::limit($sc->presenting_complaints, 100)
                        . ($sc->follow_up_date ? ' • Follow-up: ' . $sc->follow_up_date->format('M d, Y') : ''),
                ]);
            }
            foreach ($selectedPatientPrescriptions as $sp) {
                $patientVisitTimeline->push([
                    'date' => $sp->prescription_date?->format('Y-m-d') ?? '',
                    'type' => 'Prescription',
                    'title' => 'Prescription #' . $sp->id . ' (' . count($sp->items ?? []) . ' remedies)',
                    'detail' => collect($sp->items ?? [])->pluck('medicine')->filter()->implode(', '),
                ]);
            }
            $patientPayments = ClinicPayment::where('doctor_id', $this->doctor->id)
                ->where(function ($q) use ($selectedPatientAppointment) {
                    if ($selectedPatientAppointment->user_id) {
                        $q->where('patient_user_id', $selectedPatientAppointment->user_id);
                    } else {
                        $q->where('patient_name', $selectedPatientAppointment->patient_name);
                    }
                })
                ->get();
            foreach ($patientPayments as $pp) {
                $patientVisitTimeline->push([
                    'date' => $pp->payment_date?->format('Y-m-d') ?? '',
                    'type' => 'Payment',
                    'title' => "Receipt {$pp->receipt_number} (" . str_replace('_', ' ', ucfirst($pp->status)) . ')',
                    'detail' => 'Fee: PKR ' . number_format((float) $pp->total_fee, 0) . ' • Paid: PKR ' . number_format((float) $pp->amount_paid, 0),
                ]);
            }
            $patientVisitTimeline = $patientVisitTimeline->sortByDesc('date')->values();
        }

        return view('livewire.doctor-dashboard', compact(
            'appointments',
            'todayCount',
            'availabilities',
            'unavailabilities',
            'documents',
            'approvedReviews',
            'totalReviews',
            'averageRating',
            'ratingDistribution',
            'currentSubscription',
            'availablePlans',
            'paymentMethods',
            'paymentHistory',
            'canCustomAvailability',
            'canManageAppointments',
            'canReviewsInsights',
            'canClinicalRecords',
            'doctorPatients',
            'selectedPatientAppointment',
            'selectedPatientAppointments',
            'selectedPatientConsultations',
            'selectedPatientPrescriptions',
            'upcomingFollowUps',
            'overdueFollowUps',
            'onboardingSteps',
            'optionalSetupSteps',
            'onboardingProgress',
            'cities',
            'financeSummary',
            'clinicPayments',
            'clinicExpenses',
            'financeReport',
            'doctorAppointmentsForBilling',
            'isOwnerDoctor',
            'canMultiBranch',
            'canClinicStaff',
            'branches',
            'staffMembers',
            'dailyStats',
            'dailyAppointments',
            'staffBookAvailableSlots',
            'patientVisitTimeline'
        ));
    }
}
