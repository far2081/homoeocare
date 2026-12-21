<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ClinicPayment extends Model
{
    protected $fillable = [
        'receipt_number',
        'doctor_id',
        'patient_user_id',
        'appointment_id',
        'consultation_id',
        'patient_name',
        'patient_phone',
        'total_fee',
        'amount_paid',
        'remaining_balance',
        'payment_method',
        'transaction_reference',
        'payment_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_fee' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public const METHODS = ['Cash', 'Bank Transfer', 'Easypaisa', 'JazzCash'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_user_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public static function generateReceiptNumber(): string
    {
        return 'HC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }

    public static function resolveStatus(float $totalFee, float $amountPaid): string
    {
        if ($amountPaid <= 0.0) {
            return 'pending';
        }
        if ($amountPaid + 0.001 < $totalFee) {
            return 'partially_paid';
        }
        return 'paid';
    }
}
