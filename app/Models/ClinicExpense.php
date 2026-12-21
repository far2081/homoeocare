<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicExpense extends Model
{
    protected $fillable = [
        'doctor_id',
        'title',
        'category',
        'amount',
        'expense_date',
        'payment_method',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public const CATEGORIES = [
        'Clinic Rent',
        'Staff Salary',
        'Medicines and Supplies',
        'Utilities',
        'Equipment',
        'Marketing',
        'Other',
    ];

    public const METHODS = ['Cash', 'Bank Transfer', 'Easypaisa', 'JazzCash'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
