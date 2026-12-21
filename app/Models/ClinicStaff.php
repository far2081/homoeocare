<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicStaff extends Model
{
    protected $table = 'clinic_staff';

    public const ROLES = [
        'receptionist' => 'Receptionist',
        'clinic_manager' => 'Clinic Manager',
        'assistant' => 'Assistant',
    ];

    public const AVAILABLE_PERMISSIONS = [
        'view_schedule' => 'View Clinic Schedule',
        'register_patient' => 'Register Basic Patient Info',
        'create_booking' => 'Create Appointment Bookings',
        'checkin_patient' => 'Confirm Patient Check-In',
        'view_contacts' => 'View Permitted Contact Info',
        'record_payment' => 'Record Patient Payments',
        'print_receipt' => 'Print Authorized Receipts',
        'manage_branch' => 'Manage Assigned Clinic Branch',
        'manage_staff' => 'Manage Clinic Staff',
        'view_reports' => 'View Operational Reports',
    ];

    public const DEFAULT_PERMISSIONS = [
        'receptionist' => [
            'view_schedule',
            'register_patient',
            'create_booking',
            'checkin_patient',
            'view_contacts',
            'print_receipt',
        ],
        'clinic_manager' => [
            'view_schedule',
            'create_booking',
            'checkin_patient',
            'view_contacts',
            'manage_branch',
            'manage_staff',
            'view_reports',
            'print_receipt',
        ],
        'assistant' => [
            'view_schedule',
        ],
    ];

    protected $fillable = [
        'doctor_id',
        'user_id',
        'clinic_branch_id',
        'staff_role',
        'permissions',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(ClinicBranch::class, 'clinic_branch_id');
    }

    public function hasPermission(string $permission): bool
    {
        if (!$this->is_active || ($this->user && $this->user->is_suspended)) {
            return false;
        }

        // Staff never receive unrestricted clinical/admin permissions
        if (in_array($permission, ['access_clinical', 'manage_subscription', 'super_admin'], true)) {
            return false;
        }

        $perms = is_array($this->permissions)
            ? $this->permissions
            : (self::DEFAULT_PERMISSIONS[$this->staff_role] ?? []);

        return in_array($permission, $perms, true);
    }
}
