<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\DoctorSubscription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionService
{
    /**
     * Synchronize expired trial/active subscriptions reliably without requiring a queue worker or cron.
     */
    public function syncExpiredSubscriptions(?Doctor $doctor = null): int
    {
        $query = DoctorSubscription::whereIn('status', ['active', 'trial'])
            ->where('ends_at', '<=', now());

        if ($doctor) {
            $query->where('doctor_id', $doctor->id);
        }

        return $query->update([
            'status' => 'expired',
            'expired_at' => now(),
        ]);
    }

    public function getCurrentSubscription(Doctor $doctor): ?DoctorSubscription
    {
        $this->syncExpiredSubscriptions($doctor);

        $active = $doctor->subscriptions()
            ->with('plan')
            ->whereIn('status', ['active', 'trial'])
            ->where('ends_at', '>', now())
            ->latest('ends_at')
            ->first();

        if ($active) {
            return $active;
        }

        return $doctor->subscriptions()
            ->with('plan')
            ->latest('ends_at')
            ->first();
    }

    public function canStartTrial(Doctor $doctor, SubscriptionPlan $plan): bool
    {
        if ($plan->status !== 'active' || !$plan->trial_eligible || $plan->trial_days < 1) {
            return false;
        }

        $this->syncExpiredSubscriptions($doctor);

        // Prevent repeated trial abuse: one trial ever per doctor, and no active paid subscription
        $hasUsedTrial = $doctor->subscriptions()->where('is_trial', true)->exists();
        $hasActive = $doctor->subscriptions()
            ->whereIn('status', ['active', 'trial'])
            ->where('ends_at', '>', now())
            ->exists();

        return !$hasUsedTrial && !$hasActive;
    }

    public function activateTrial(Doctor $doctor, SubscriptionPlan $plan): ?DoctorSubscription
    {
        return DB::transaction(function () use ($doctor, $plan) {
            $lockedDoctor = Doctor::where('id', $doctor->id)->lockForUpdate()->firstOrFail();

            if (!$this->canStartTrial($lockedDoctor, $plan)) {
                return null;
            }

            $now = now();

            return DoctorSubscription::create([
                'doctor_id' => $lockedDoctor->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'trial',
                'is_trial' => true,
                'starts_at' => $now,
                'ends_at' => $now->copy()->addDays($plan->trial_days),
            ]);
        });
    }

    public function submitPayment(
        Doctor $doctor,
        SubscriptionPlan $plan,
        string $paymentMethod,
        string $transactionReference,
        UploadedFile $proof
    ): SubscriptionPayment {
        $extension = strtolower($proof->getClientOriginalExtension() ?: $proof->extension() ?: 'bin');
        $safeFilename = Str::uuid()->toString() . '.' . $extension;
        $storedPath = $proof->storeAs('payment-proofs/' . $doctor->id, $safeFilename, 'local');

        return SubscriptionPayment::create([
            'doctor_id' => $doctor->id,
            'subscription_plan_id' => $plan->id,
            'payment_method' => $paymentMethod,
            'amount_pkr' => $plan->price_pkr, // Strictly calculated from plan on server
            'transaction_reference' => trim($transactionReference),
            'proof_path' => $storedPath,
            'proof_original_name' => Str::limit(basename($proof->getClientOriginalName()), 150, ''),
            'status' => 'pending',
        ]);
    }

    public function approvePayment(SubscriptionPayment $payment, User $admin): ?DoctorSubscription
    {
        return DB::transaction(function () use ($payment, $admin) {
            $lockedPayment = SubscriptionPayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                return null; // Prevent duplicate approval
            }

            $doctor = Doctor::where('id', $lockedPayment->doctor_id)->lockForUpdate()->firstOrFail();
            $plan = SubscriptionPlan::findOrFail($lockedPayment->subscription_plan_id);

            $this->syncExpiredSubscriptions($doctor);

            $currentActive = $doctor->subscriptions()
                ->whereIn('status', ['active', 'trial'])
                ->where('ends_at', '>', now())
                ->latest('ends_at')
                ->first();

            $now = now();
            // Renewal preserves previous subscription history; if active exists, extend from its ends_at
            $startsAt = $currentActive ? $currentActive->ends_at->copy() : $now;
            $endsAt = $startsAt->copy()->addDays($plan->duration_days);

            $subscription = DoctorSubscription::create([
                'doctor_id' => $doctor->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'active',
                'is_trial' => false,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]);

            $lockedPayment->update([
                'status' => 'approved',
                'doctor_subscription_id' => $subscription->id,
                'reviewed_by' => $admin->id,
                'reviewed_at' => $now,
                'rejection_reason' => null,
            ]);

            return $subscription;
        });
    }

    public function rejectPayment(SubscriptionPayment $payment, User $admin, string $reason): bool
    {
        return DB::transaction(function () use ($payment, $admin, $reason) {
            $lockedPayment = SubscriptionPayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                return false;
            }

            $lockedPayment->update([
                'status' => 'rejected',
                'rejection_reason' => trim($reason),
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return true;
        });
    }

    public function canAccessFeature(Doctor $doctor, string $feature): bool
    {
        $gatedFeatures = SubscriptionSetting::getGatedFeatures();

        if (!in_array($feature, $gatedFeatures, true)) {
            return true;
        }

        $subscription = $this->getCurrentSubscription($doctor);

        if (!$subscription || !$subscription->isCurrentlyValid()) {
            return false;
        }

        $planFeatures = $subscription->plan?->restricted_features;

        // If plan defines specific restricted_features, check inclusion; otherwise active subscription grants access
        if (is_array($planFeatures) && !empty($planFeatures)) {
            return in_array($feature, $planFeatures, true);
        }

        return true;
    }
}
