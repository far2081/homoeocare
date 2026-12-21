<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PrescriptionPrintController extends Controller
{
    public function show(Prescription $prescription): View
    {
        $user = Auth::user();

        if (!$user || $user->is_suspended) {
            abort(403);
        }

        $isOwningDoctor = $user->role === 'doctor' && $user->doctor?->id === $prescription->doctor_id;
        $isOwningPatient = $user->role === 'patient' && $prescription->patient_user_id === $user->id;

        if (!$isOwningDoctor && !$isOwningPatient) {
            abort(403, 'Unauthorized access to prescription.');
        }

        $prescription->load(['doctor', 'consultation']);

        return view('prescriptions.print', compact('prescription'));
    }
}
