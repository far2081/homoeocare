<?php

namespace App\Livewire;

use App\Mail\AppointmentRequestedMail;
use App\Models\Appointment;
use App\Models\ClinicBranch;
use App\Models\Doctor;
use App\Models\DoctorReview;
use App\Models\PlatformSetting;
use App\Models\ReviewReport;
use App\Services\AppointmentSlotService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DoctorProfile extends Component
{
    public Doctor $doctor;

    public bool $showAppointmentModal = false;
    public bool $appointmentSubmitted = false;

    public string $patient_name = '';
    public string $patient_phone = '';
    public string $patient_email = '';
    public string $preferred_date = '';
    public string $slot_start_time = '';
    public string $selected_branch_id = '';
    public string $notes = '';
    public string $bookingError = '';
    public string $bookedSummary = '';

    // Review reporting
    public ?int $reportingReviewId = null;
    public string $reportReason = '';
    public string $reportFlash = '';
    public string $reportError = '';

    public function mount(string $slug): void
    {
        $this->doctor = Doctor::where('slug', $slug)
            ->where('application_status', 'approved')
            ->firstOrFail();

        $this->preferred_date = now(config('app.timezone', 'UTC'))->addDay()->format('Y-m-d');
        $this->selectFirstAvailableSlot();

        if (Auth::check() && Auth::user()->role === 'patient') {
            $user = Auth::user();
            $this->patient_name = $user->name;
            $this->patient_phone = $user->phone ?? '';
            $this->patient_email = $user->email;
        }
    }

    public function updatedPreferredDate(): void
    {
        $this->bookingError = '';
        $this->selectFirstAvailableSlot();
    }

    public function updatedSelectedBranchId(): void
    {
        $this->bookingError = '';
        $this->selectFirstAvailableSlot();
    }

    protected function resolveSelectedBranch(): ?ClinicBranch
    {
        if ($this->selected_branch_id === '') {
            return null;
        }

        return ClinicBranch::where('id', (int) $this->selected_branch_id)
            ->where('doctor_id', $this->doctor->id)
            ->where('is_active', true)
            ->first();
    }

    protected function selectFirstAvailableSlot(): void
    {
        $slotData = app(AppointmentSlotService::class)->getSlotsForDate(
            $this->doctor,
            $this->preferred_date,
            $this->resolveSelectedBranch()
        );
        $this->slot_start_time = $slotData['available'][0]['start'] ?? '';
    }

    public function selectSlot(string $start): void
    {
        $this->slot_start_time = $start;
        $this->bookingError = '';
    }

    public function openAppointmentModal(): void
    {
        $this->appointmentSubmitted = false;
        $this->bookingError = '';
        $this->selectFirstAvailableSlot();
        $this->showAppointmentModal = true;
    }

    public function submitAppointment(): void
    {
        $this->bookingError = '';

        $validated = $this->validate([
            'patient_name' => 'required|string|min:2|max:120',
            'patient_phone' => 'required|string|min:7|max:30',
            'patient_email' => 'nullable|email|max:120',
            'preferred_date' => 'required|date|after_or_equal:today',
            'slot_start_time' => 'required|string|size:5',
            'selected_branch_id' => 'nullable|integer',
            'notes' => 'nullable|string|max:500',
        ], [
            'slot_start_time.required' => 'Please select an available time slot.',
        ]);

        $branch = null;
        $branchId = !empty($validated['selected_branch_id']) ? (int) $validated['selected_branch_id'] : null;
        if ($branchId !== null) {
            $branch = ClinicBranch::where('id', $branchId)
                ->where('doctor_id', $this->doctor->id)
                ->where('is_active', true)
                ->first();
            if (!$branch) {
                $this->bookingError = 'Selected clinic branch is not available.';
                return;
            }
        }

        $slotService = app(AppointmentSlotService::class);
        $appointment = null;

        try {
            $appointment = DB::transaction(function () use ($validated, $slotService, $branchId, $branch) {
                $lockedDoctor = Doctor::where('id', $this->doctor->id)->lockForUpdate()->firstOrFail();

                $slot = $slotService->findAvailableSlot(
                    $lockedDoctor,
                    $validated['preferred_date'],
                    $validated['slot_start_time'],
                    $branch
                );

                if (!$slot) {
                    return null;
                }

                $activeSlotKey = $lockedDoctor->id . '|' . $validated['preferred_date'] . '|' . $slot['start'];

                return Appointment::create([
                    'doctor_id' => $lockedDoctor->id,
                    'clinic_branch_id' => $branchId,
                    'user_id' => (Auth::check() && Auth::user()->role === 'patient') ? Auth::id() : null,
                    'patient_name' => $validated['patient_name'],
                    'patient_phone' => $validated['patient_phone'],
                    'patient_email' => $validated['patient_email'] ?: null,
                    'preferred_date' => $validated['preferred_date'],
                    'preferred_time' => $slot['label'],
                    'slot_start_time' => $slot['start'],
                    'slot_end_time' => $slot['end'],
                    'active_slot_key' => $activeSlotKey,
                    'notes' => $validated['notes'] ?: null,
                    'status' => 'requested',
                ]);
            });
        } catch (QueryException) {
            $this->bookingError = 'This time slot was just booked by another patient. Please select another available slot.';
            $this->selectFirstAvailableSlot();
            return;
        }

        if (!$appointment) {
            $this->bookingError = 'The selected time slot is no longer available. Please choose another slot.';
            $this->selectFirstAvailableSlot();
            return;
        }

        if (!empty($this->doctor->email) && PlatformSetting::isEnabled('notify_new_appointment')) {
            try {
                Mail::to($this->doctor->email)->send(new AppointmentRequestedMail($appointment->load('doctor')));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->bookedSummary = $appointment->preferred_date->format('M d, Y') . ' (' . $appointment->preferred_time . ')';
        $this->reset(['patient_name', 'patient_phone', 'patient_email', 'notes']);
        $this->appointmentSubmitted = true;
    }

    public function openReportModal(int $reviewId): void
    {
        if (!Auth::check()) {
            return;
        }

        DoctorReview::where('id', $reviewId)
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'approved')
            ->firstOrFail();

        $this->reportingReviewId = $reviewId;
        $this->reportReason = '';
        $this->reportError = '';
        $this->reportFlash = '';
        $this->resetErrorBag('reportReason');
    }

    public function closeReportModal(): void
    {
        $this->reportingReviewId = null;
        $this->reportReason = '';
        $this->reportError = '';
    }

    public function submitReport(): void
    {
        if (!Auth::check() || !$this->reportingReviewId) {
            abort(403);
        }

        $validated = $this->validate([
            'reportReason' => 'required|string|min:5|max:500',
        ]);

        $review = DoctorReview::where('id', $this->reportingReviewId)
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'approved')
            ->firstOrFail();

        try {
            ReviewReport::create([
                'doctor_review_id' => $review->id,
                'user_id' => Auth::id(),
                'reason' => trim($validated['reportReason']),
                'status' => 'open',
            ]);
        } catch (QueryException) {
            $this->reportError = 'You have already reported this review.';
            return;
        }

        $this->reportingReviewId = null;
        $this->reportReason = '';
        $this->reportFlash = 'Thank you. Your report has been submitted for administrative review.';
    }

    public function render()
    {
        $slotData = app(AppointmentSlotService::class)->getSlotsForDate(
            $this->doctor,
            $this->preferred_date,
            $this->resolveSelectedBranch()
        );

        $approvedReviews = DoctorReview::with('patient')
            ->where('doctor_id', $this->doctor->id)
            ->where('status', 'approved')
            ->latest()
            ->get();

        $totalReviews = $approvedReviews->count();
        $averageRating = $totalReviews > 0 ? round((float) $approvedReviews->avg('rating'), 1) : 0.0;

        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $approvedReviews->where('rating', $star)->count();
            $ratingDistribution[$star] = [
                'count' => $count,
                'percent' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $activeBranches = ClinicBranch::where('doctor_id', $this->doctor->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.doctor-profile', compact(
            'slotData',
            'approvedReviews',
            'totalReviews',
            'averageRating',
            'ratingDistribution',
            'activeBranches'
        ))->title($this->doctor->full_name . ' — HOMEOCARE Pakistan');
    }
}
