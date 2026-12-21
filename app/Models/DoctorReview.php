<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorReview extends Model
{
    protected $fillable = [
        'doctor_id',
        'user_id',
        'appointment_id',
        'rating',
        'title',
        'comment',
        'status',
        'moderation_reason',
        'moderated_by',
        'moderated_at',
        'is_verified_patient',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_verified_patient' => 'boolean',
        'moderated_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ReviewReport::class, 'doctor_review_id');
    }

    public function getPublicAuthorNameAttribute(): string
    {
        $name = trim($this->patient?->name ?? '');
        if ($name === '') {
            return 'Verified Patient';
        }
        $parts = preg_split('/\s+/', $name);
        $first = $parts[0] ?? 'Patient';
        if (count($parts) > 1) {
            return $first . ' ' . strtoupper(substr($parts[count($parts) - 1], 0, 1)) . '.';
        }
        return $first;
    }
}
