<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsPatient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('patient.login');
        }

        if (Auth::user()->role !== 'patient' || Auth::user()->is_suspended) {
            abort(403, 'Unauthorized or suspended account.');
        }

        return $next($request);
    }
}
