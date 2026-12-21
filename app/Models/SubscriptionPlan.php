<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_pkr',
        'duration_days',
        'trial_eligible',
        'trial_days',
        'features',
        'restricted_features',
        'max_monthly_appointments',
        'status',
    ];

    protected $casts = [
        'price_pkr' => 'integer',
        'duration_days' => 'integer',
        'trial_eligible' => 'boolean',
        'trial_days' => 'integer',
        'features' => 'array',
        'restricted_features' => 'array',
        'max_monthly_appointments' => 'integer',
    ];

    public const FEATURE_LABELS = [
        'custom_availability' => 'Custom Weekly Availability & Holidays',
        'appointment_management' => 'Confirm & Complete Appointments',
        'reviews_insights' => 'Patient Reviews & Ratings Insights',
        'clinical_records' => 'Consultations, Prescriptions & Follow-Ups',
        'multi_branch' => 'Multiple Clinic & Branch Management',
        'clinic_staff' => 'Clinic Staff & Receptionist Accounts',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(DoctorSubscription::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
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
