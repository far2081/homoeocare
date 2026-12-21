<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDoctor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('doctor.login');
        }

        $user = Auth::user();

        if ($user->is_suspended) {
            abort(403, 'Unauthorized or suspended account.');
        }

        if ($user->role === 'doctor') {
            return $next($request);
        }

        if ($user->role === 'staff') {
            $staff = $user->clinicStaff;
            if (!$staff || !$staff->is_active || !$staff->doctor || ($staff->doctor->user && $staff->doctor->user->is_suspended)) {
                abort(403, 'Unauthorized or suspended staff account.');
            }
            return $next($request);
        }

        abort(403, 'Unauthorized or suspended account.');
    }
}
