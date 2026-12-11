<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;

class EnsureGearsenseRole
{
    /**
     * Memastikan role pengguna pada sesi sesuai dengan role yang diizinkan (RBAC Server-Side).
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $currentRole = strtoupper((string) session('gearsense_role', ''));
        $allowedRoles = array_map(fn ($r) => strtoupper(trim($r)), $roles);

        if ($currentRole === '' || !in_array($currentRole, $allowedRoles, true)) {
            try {
                SecurityAuditLog::create([
                    'user_id'     => session('gearsense_user_id'),
                    'username'    => session('gearsense_username', 'guest'),
                    'event_type'  => 'RBAC_ACCESS_DENIED',
                    'severity'    => 'WARNING',
                    'description' => 'Percobaan akses tidak sah ke ' . $request->method() . ' /' . ltrim($request->path(), '/') . ' oleh role ' . ($currentRole ?: 'NONE') . '.',
                    'ip_address'  => $request->ip(),
                    'user_agent'  => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {}

            $message = 'Akses ditolak. Fitur ini hanya dapat diakses oleh Administrator.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 403);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
