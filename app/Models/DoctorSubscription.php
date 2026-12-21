<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSubscription extends Model
{
    protected $fillable = [
        'doctor_id',
        'subscription_plan_id',
        'status',
        'is_trial',
        'starts_at',
        'ends_at',
        'expired_at',
    ];

    protected $casts = [
        'is_trial' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function isCurrentlyValid(): bool
    {
        return in_array($this->status, ['active', 'trial'], true)
            && $this->ends_at !== null
            && $this->ends_at->isFuture();
    }

    public function remainingDays(): int
    {
        if (!$this->isCurrentlyValid()) {
            return 0;
        }

        return max(0, (int) now()->diffInDays($this->ends_at, false));
    }
}
