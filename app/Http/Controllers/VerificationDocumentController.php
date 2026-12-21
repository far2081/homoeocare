<?php

namespace App\Http\Controllers;

use App\Models\DoctorVerificationDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationDocumentController extends Controller
{
    public function download(DoctorVerificationDocument $document): StreamedResponse
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $isAdmin = $user->role === 'admin';
        $isOwnerDoctor = $user->role === 'doctor' && $user->doctor?->id === $document->doctor_id;

        if (!$isAdmin && !$isOwnerDoctor) {
            abort(403, 'Unauthorized access to verification document.');
        }

        if (!Storage::disk('local')->exists($document->stored_path)) {
            abort(404, 'Document file not found.');
        }

        $safeDownloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $document->original_name) ?: 'verification-document';

        return Storage::disk('local')->download($document->stored_path, $safeDownloadName);
    }
}
