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

        if (Auth::user()->role !== 'doctor' || Auth::user()->is_suspended) {
            abort(403, 'Unauthorized or suspended account.');
        }

        return $next($request);
    }
}
