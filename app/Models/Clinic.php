<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'city',
        'address',
        'phone',
        'timings',
        'services',
        'lead_doctor_name',
        'is_verified_partner',
        'is_demo',
    ];

    protected $casts = [
        'is_verified_partner' => 'boolean',
        'is_demo' => 'boolean',
    ];

    public function getServicesListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->services ?? ''))));
    }
}
