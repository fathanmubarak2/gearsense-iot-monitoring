<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;

class VerifyIotApiKey
{
    /**
     * Memvalidasi X-API-KEY (atau Bearer Token) dari perangkat IoT ESP32.
     */
    public function handle(Request $request, Closure $next)
    {
        $expectedKey = trim((string) config('services.gearsense_iot.api_key', ''));

        if ($expectedKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi server IoT API Key belum diatur.',
            ], 503);
        }

        $providedKey = trim((string) $request->header('X-API-KEY', ''));
        if ($providedKey === '') {
            $bearer = $request->bearerToken();
            if ($bearer) {
                $providedKey = trim($bearer);
            }
        }

        if ($providedKey === '' || !hash_equals($expectedKey, $providedKey)) {
            try {
                SecurityAuditLog::create([
                    'user_id'     => null,
                    'username'    => $request->input('node_code', 'unknown-iot'),
                    'event_type'  => 'IOT_UNAUTHORIZED_API',
                    'severity'    => 'WARNING',
                    'description' => 'Permintaan IoT API ditolak karena X-API-KEY tidak valid/kosong pada ' . $request->method() . ' /' . ltrim($request->path(), '/') . '.',
                    'ip_address'  => $request->ip(),
                    'user_agent'  => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {}

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: X-API-KEY perangkat IoT tidak valid atau tidak disertakan.',
            ], 401);
        }

        return $next($request);
    }
}
