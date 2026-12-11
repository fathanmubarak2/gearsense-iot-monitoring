<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureGearsenseAuthenticated
{
    /**
     * Pastikan pengguna sudah login dengan sesi Gearsense yang valid.
     */
    public function handle(Request $request, Closure $next)
    {
        $userId = session('gearsense_user_id');
        $role = strtoupper((string) session('gearsense_role', ''));

        if (empty($userId) || !in_array($role, ['ADMINISTRATOR', 'OPERATOR'], true)) {
            return $this->unauthenticatedResponse($request);
        }

        // Sinkronkan status aktif & role terbaru dari database jika koneksi DB tersedia
        try {
            $user = User::find($userId);
            if (!$user || strtoupper((string) $user->status) !== 'AKTIF') {
                $request->session()->forget([
                    'gearsense_user',
                    'gearsense_username',
                    'gearsense_role',
                    'gearsense_user_id',
                ]);
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return $this->unauthenticatedResponse(
                    $request,
                    'Sesi tidak valid atau akun Anda dinonaktifkan. Silakan login kembali.'
                );
            }

            if ($user->role !== $role) {
                session(['gearsense_role' => $user->role]);
            }
        } catch (\Throwable $e) {
            // Abaikan hanya jika DB sedang tidak dapat dijangkau sementara
        }

        return $next($request);
    }

    protected function unauthenticatedResponse(Request $request, string $message = 'Silakan login terlebih dahulu untuk mengakses sistem.')
    {
        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'success'  => false,
                'message'  => $message,
                'redirect' => route('login'),
            ], 401);
        }

        return redirect()->route('login')->with('error', $message);
    }

    protected function wantsJsonResponse(Request $request): bool
    {
        if ($request->expectsJson() || $request->ajax() || !$request->isMethod('GET')) {
            return true;
        }

        return $request->is('*/live-data', '*/live-status');
    }
}
