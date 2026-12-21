<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'slug',
        'email',
        'phone',
        'whatsapp',
        'qualification',
        'nch_registration_number',
        'city',
        'clinic_name',
        'clinic_address',
        'areas_of_practice',
        'bio',
        'consultation_availability',
        'consultation_fee',
        'default_slot_duration',
        'break_start',
        'break_end',
        'max_daily_appointments',
        'booking_instructions',
        'experience_years',
        'application_status',
        'nch_verification_status',
        'nch_submitted_at',
        'nch_reviewed_at',
        'nch_review_reason',
        'admin_notes',
        'onboarding_completed_at',
        'onboarding_dismissed',
        'is_featured',
        'is_demo',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_demo' => 'boolean',
        'onboarding_dismissed' => 'boolean',
        'consultation_fee' => 'integer',
        'experience_years' => 'integer',
        'nch_submitted_at' => 'datetime',
        'nch_reviewed_at' => 'datetime',
        'onboarding_completed_at' => 'datetime',
    ];

    public function scopePubliclyVisible($query)
    {
        return $query->where('application_status', 'approved')
            ->when(!app()->environment(['local', 'testing']), fn ($q) => $q->where('is_demo', false));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(ClinicBranch::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(ClinicStaff::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function verificationDocuments(): HasMany
    {
        return $this->hasMany(DoctorVerificationDocument::class);
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(DoctorUnavailability::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(DoctorReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(DoctorReview::class)->where('status', 'approved');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(DoctorSubscription::class);
    }

    public function subscriptionPayments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function clinicPayments(): HasMany
    {
        return $this->hasMany(ClinicPayment::class);
    }

    public function clinicExpenses(): HasMany
    {
        return $this->hasMany(ClinicExpense::class);
    }

    public function getSpecialtiesListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->areas_of_practice ?? ''))));
    }

    public function getInitialsAttribute(): string
    {
        $clean = preg_replace('/^(Dr\.|H\.?Dr\.?)\s+/i', '', $this->full_name);
        $parts = preg_split('/\s+/', trim($clean));
        $first = strtoupper(substr($parts[0] ?? 'D', 0, 1));
        $last = strtoupper(substr($parts[count($parts) - 1] ?? 'R', 0, 1));
        return count($parts) > 1 ? $first . $last : $first;
    }

    public function isNchVerified(): bool
    {
        return $this->nch_verification_status === 'verified';
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
