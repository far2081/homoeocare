<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    public function download(SubscriptionPayment $payment): StreamedResponse
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $isAdmin = $user->role === 'admin';
        $isOwnerDoctor = $user->role === 'doctor' && $user->doctor?->id === $payment->doctor_id;

        if (!$isAdmin && !$isOwnerDoctor) {
            abort(403, 'Unauthorized access to payment proof.');
        }

        if (!Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'Payment proof file not found.');
        }

        $safeDownloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $payment->proof_original_name) ?: 'payment-proof';

        return Storage::disk('local')->download($payment->proof_path, $safeDownloadName);
    }
}
