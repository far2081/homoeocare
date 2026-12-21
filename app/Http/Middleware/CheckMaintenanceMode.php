<?php

namespace App\Http\Middleware;

use App\Models\PlatformSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (PlatformSetting::get('maintenance_mode', '0') === '1') {
            $isAdminRoute = $request->is('admin') || $request->is('admin/*') || $request->is('up');
            $isAdminUser = Auth::check() && Auth::user()->role === 'admin';

            if (!$isAdminRoute && !$isAdminUser) {
                return response()->view('errors.maintenance', [
                    'settings' => PlatformSetting::allSettings(),
                ], 503);
            }
        }

        return $next($request);
    }
}
