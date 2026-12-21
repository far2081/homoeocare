<?php

namespace App\Http\Controllers;

use App\Models\ClinicPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReceiptPrintController extends Controller
{
    public function show(ClinicPayment $payment): View
    {
        $user = Auth::user();

        if (!$user || $user->is_suspended) {
            abort(403);
        }

        $isOwningDoctor = $user->role === 'doctor' && $user->doctor?->id === $payment->doctor_id;
        $isOwningPatient = $user->role === 'patient' && $payment->patient_user_id === $user->id;

        if (!$isOwningDoctor && !$isOwningPatient) {
            abort(403, 'Unauthorized access to payment receipt.');
        }

        $payment->load(['doctor', 'appointment', 'consultation']);

        return view('receipts.print', compact('payment'));
    }
}
