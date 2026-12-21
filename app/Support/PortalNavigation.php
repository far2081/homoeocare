<?php

namespace App\Support;

use App\Models\User;

class PortalNavigation
{
    public static function dashboardRouteFor(?User $user): string
    {
        if (!$user) {
            return 'home';
        }

        return match ($user->role) {
            'admin' => 'admin.dashboard',
            'doctor', 'staff' => 'doctor.dashboard',
            'patient' => 'patient.dashboard',
            default => 'home',
        };
    }

    public static function dashboardUrlFor(?User $user): string
    {
        return route(self::dashboardRouteFor($user));
    }

    public static function safeBackUrl(?User $user, ?string $referrer = null, ?string $fallbackUrl = null): string
    {
        $fallback = $fallbackUrl ?? self::dashboardUrlFor($user);

        if (!$referrer) {
            $referrer = url()->previous();
        }

        if (empty($referrer)) {
            return $fallback;
        }

        $parsed = parse_url($referrer);
        if (!$parsed || empty($parsed['path'])) {
            return $fallback;
        }

        // Only allow http/https or relative paths
        if (isset($parsed['scheme']) && !in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return $fallback;
        }

        // Reject external hosts
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $reqHost = request()?->getHost();
        $refHost = $parsed['host'] ?? null;

        if ($refHost !== null && $refHost !== $reqHost && $refHost !== $appHost) {
            return $fallback;
        }

        $path = '/' . ltrim($parsed['path'], '/');
        $currentPath = request()?->getPathInfo() ?? '/';

        // Avoid redirecting back to the exact same URL or login/auth endpoints
        if ($path === $currentPath || str_contains($path, '/login') || str_contains($path, '/register')) {
            return $fallback;
        }

        // Enforce strict role isolation on portal paths
        $role = $user?->role;
        if (str_starts_with($path, '/admin') && $role !== 'admin') {
            return $fallback;
        }
        if (str_starts_with($path, '/doctor') && !in_array($role, ['doctor', 'staff'], true)) {
            return $fallback;
        }
        if (str_starts_with($path, '/patient') && $role !== 'patient') {
            return $fallback;
        }

        return $referrer;
    }
}
