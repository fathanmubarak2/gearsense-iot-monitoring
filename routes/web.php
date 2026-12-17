<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TelemetryController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\IncidentController;

/*
|--------------------------------------------------------------------------
| Gearsense Monitoring - Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root URL ke Dashboard jika sudah login, atau ke Login jika belum
Route::get('/', function () {
    if (session()->has('gearsense_user_id') && session()->has('gearsense_role')) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// Switch Language (ID / EN)
Route::get('/locale/{lang}', function (string $lang) {
    $locale = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
    session(['gearsense_locale' => $locale]);
    return redirect()->back()->withCookie(cookie('gearsense_locale', $locale, 60 * 24 * 365));
})->name('locale.switch');

// Halaman Login
Route::get('/login', function () {
    if (session()->has('gearsense_user_id') && session()->has('gearsense_role')) {
        return redirect('/dashboard');
    }
    return view('login');
})->name('login');

// Proses Login (Otentikasi Riil Database Backend + Rate Limiter + Session Regeneration)
Route::post('/login', function (Request $request) {
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ], [
        'username.required' => 'Silakan masukkan username Anda.',
        'password.required' => 'Silakan masukkan kata sandi Anda.',
    ]);

    $username = trim((string) $request->input('username', ''));
    $password = (string) $request->input('password', '');
    $ip = $request->ip();
    $throttleKey = Str::lower($username) . '|' . $ip;
    $maxAttempts = 5;
    $decaySeconds = 60;

    if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
        $seconds = RateLimiter::availableIn($throttleKey);
        try {
            \App\Models\SecurityAuditLog::create([
                'username'    => $username !== '' ? $username : 'unknown',
                'event_type'  => 'AUTH_THROTTLED',
                'severity'    => 'DANGER',
                'description' => "Percobaan login diblokir sementara ({$seconds} detik) karena melebihi batas gagal login untuk '{$username}'.",
                'ip_address'  => $ip,
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return back()
            ->withInput($request->only('username'))
            ->with('error', "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.");
    }

    try {
        // Cari pengguna berdasarkan username
        $user = \App\Models\User::where('username', $username)->first();

        // 1. Validasi: Jika username tidak ditemukan di database
        if (!$user) {
            RateLimiter::hit($throttleKey, $decaySeconds);
            return back()->withInput($request->only('username'))->with('error', 'Username tidak terdaftar di sistem.');
        }

        // 2. Validasi: Jika status akun nonaktif
        if ($user->status !== 'AKTIF') {
            RateLimiter::hit($throttleKey, $decaySeconds);
            return back()->withInput($request->only('username'))->with('error', 'Akun ' . $user->username . ' berstatus Nonaktif. Hubungi Administrator.');
        }

        // 3. Validasi: Kecocokan Password (Bcrypt Hash murni dari Database)
        if (!\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            RateLimiter::hit($throttleKey, $decaySeconds);
            try {
                \App\Models\SecurityAuditLog::create([
                    'user_id'     => $user->id,
                    'username'    => $user->username,
                    'event_type'  => 'AUTH_FAILED',
                    'severity'    => 'WARNING',
                    'description' => 'Percobaan login gagal (kata sandi salah).',
                    'ip_address'  => $ip,
                    'user_agent'  => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {}

            return back()->withInput($request->only('username'))->with('error', 'Kata sandi yang Anda masukkan salah.');
        }

        // Login Berhasil -> Reset hitungan percobaan gagal & perbarui data login terakhir
        RateLimiter::clear($throttleKey);

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);

        // Regenerasi ID session untuk mencegah session fixation lalu simpan sesi login
        $request->session()->regenerate();
        session([
            'gearsense_user_id'  => $user->id,
            'gearsense_user'     => $user->name,
            'gearsense_username' => $user->username,
            'gearsense_role'     => $user->role, // 'ADMINISTRATOR' atau 'OPERATOR'
        ]);

        // Catat ke Log Audit Keamanan
        try {
            \App\Models\SecurityAuditLog::create([
                'user_id'     => $user->id,
                'username'    => $user->username,
                'event_type'  => 'AUTH_LOGIN',
                'severity'    => 'INFO',
                'description' => 'Login berhasil sebagai ' . $user->role . '.',
                'ip_address'  => $ip,
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return redirect('/dashboard');

    } catch (\Throwable $e) {
        return back()->withInput($request->only('username'))->with('error', 'Koneksi database bermasalah: ' . $e->getMessage() . '. Pastikan MySQL di XAMPP/Laragon sudah menyala.');
    }
})->middleware('throttle:20,1')->name('login.post');

// =========================================================================
// ROUTE TERPROTEKSI AUTENTIKASI SESSION (ADMINISTRATOR & OPERATOR)
// =========================================================================
Route::middleware(['gearsense.auth'])->group(function () {
    // Halaman Dashboard Monitoring Utama
    Route::get('/dashboard', function () {
        $anomaliesToday = \App\Models\VibrationTelemetry::whereDate('recorded_at', \Carbon\Carbon::today('Asia/Jakarta'))
            ->whereIn('condition', ['SCORING', 'DAMAGED'])
            ->count();
        $deviceNodes = \App\Models\DeviceNode::orderBy('id', 'asc')->get();
        $dbIncidents = IncidentController::buildDashboardIncidentsQuery(null, 'ALL')
            ->take(15)
            ->get();
        $openIncidentsCount = \App\Models\IncidentLog::where('status', '!=', 'RESOLVED')->count();
        return view('dashboard', compact('anomaliesToday', 'deviceNodes', 'dbIncidents', 'openIncidentsCount'));
    })->name('dashboard');

    // Manajemen Status Insiden (OPEN -> RESOLVED)
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidents/{id}/resolve', [IncidentController::class, 'resolve'])->name('incidents.resolve');

    // Halaman Live Monitoring Getaran Real-Time
    Route::get('/live-monitoring', function () {
        $deviceNodes = \App\Models\DeviceNode::orderBy('id', 'asc')->get();
        return view('live-monitoring', compact('deviceNodes'));
    })->name('live-monitoring');

    // Halaman Riwayat Pengukuran Telemetri Getaran (Baca & Ekspor)
    Route::get('/telemetry/latest', [TelemetryController::class, 'latest'])->name('telemetry.latest');
    Route::get('/riwayat-pengukuran', [TelemetryController::class, 'historyView'])->name('riwayat-pengukuran');
    Route::get('/riwayat-pengukuran/table-data', [TelemetryController::class, 'tableData'])->name('riwayat-pengukuran.table-data');
    Route::get('/riwayat-pengukuran/live-data', [TelemetryController::class, 'liveHistoryData'])->name('riwayat-pengukuran.live-data');
    Route::get('/riwayat-pengukuran/export-csv', [TelemetryController::class, 'exportCsv'])->name('riwayat-pengukuran.export-csv');
    Route::post('/sensor-timer/action', [DeviceController::class, 'sensorTimerAction'])->name('sensor-timer.action');

    // Halaman yang Dihapus (Dialihkan Otomatis ke Dashboard)
    Route::get('/diagnosis-ai', function () {
        return redirect('/dashboard');
    })->name('diagnosis-ai');

    Route::get('/status-sensor', function () {
        return redirect('/dashboard');
    })->name('status-sensor');

    Route::get('/kontrol-perangkat', function () {
        return redirect('/dashboard');
    })->name('kontrol-perangkat');

    Route::get('/log-keamanan', function () {
        return redirect('/dashboard');
    })->name('log-keamanan');

    Route::get('/tentang-sistem', function () {
        return redirect('/dashboard');
    })->name('tentang-sistem');

    // =====================================================================
    // ROUTE KHUSUS ROLE ADMINISTRATOR
    // =====================================================================
    Route::middleware(['gearsense.role:ADMINISTRATOR'])->group(function () {
        // Penghapusan Data Riwayat Telemetri
        Route::post('/riwayat-pengukuran/check-delete-count', [TelemetryController::class, 'checkDeleteDataRange'])->name('riwayat-pengukuran.check-delete-count');
        Route::post('/riwayat-pengukuran/delete-data', [TelemetryController::class, 'deleteDataRange'])->name('riwayat-pengukuran.delete-data');

        // Manajemen Pengguna (CRUD)
        Route::get('/manajemen-pengguna', [UserController::class, 'index'])->name('manajemen-pengguna');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Manajemen Perangkat ESP32 (CRUD Multi-ESP)
        Route::get('/manajemen-esp', [DeviceController::class, 'espManagement'])->name('manajemen-esp');
        Route::get('/manajemen-esp/live-status', [DeviceController::class, 'espLiveStatus'])->name('manajemen-esp.live-status');
        Route::post('/manajemen-esp/nodes', [DeviceController::class, 'storeEsp'])->name('manajemen-esp.store');
        Route::post('/manajemen-esp/nodes/bulk-delete', [DeviceController::class, 'bulkDestroyEsp'])->name('manajemen-esp.bulk-delete');
        Route::post('/manajemen-esp/nodes/{id}', [DeviceController::class, 'updateEsp'])->name('manajemen-esp.update');
        Route::delete('/manajemen-esp/nodes/{id}', [DeviceController::class, 'destroyEsp'])->name('manajemen-esp.destroy');

        // Konfigurasi Telegram
        Route::get('/konfigurasi-telegram', [TelegramController::class, 'index'])->name('konfigurasi-telegram');
        Route::post('/telegram/config', [TelegramController::class, 'saveConfig'])->name('telegram.save-config');
        Route::post('/telegram/recipients', [TelegramController::class, 'addRecipient'])->name('telegram.add-recipient');
        Route::post('/telegram/recipients/{id}/toggle-mute', [TelegramController::class, 'toggleMute'])->name('telegram.toggle-mute');
        Route::delete('/telegram/recipients/{id}', [TelegramController::class, 'deleteRecipient'])->name('telegram.delete-recipient');
        Route::post('/telegram/test-dispatch', [TelegramController::class, 'testDispatch'])->name('telegram.test-dispatch');

        // Aksi Perangkat & Audit
        Route::post('/device/motor', [DeviceController::class, 'toggleMotor'])->name('device.toggle-motor');
        Route::post('/device/speed', [DeviceController::class, 'updateSpeed'])->name('device.update-speed');
        Route::post('/device/emergency-stop', [DeviceController::class, 'emergencyStop'])->name('device.emergency-stop');
        Route::post('/device/sampling-rate', [DeviceController::class, 'setSamplingRate'])->name('device.set-sampling-rate');
        Route::post('/device/reboot', [DeviceController::class, 'reboot'])->name('device.reboot');
        Route::post('/audit-logs/clear', [AuditLogController::class, 'clear'])->name('audit-logs.clear');
    });
});

// Logout (hanya via POST + CSRF agar aman dari Logout CSRF)
Route::post('/logout', function (Request $request) {
    $request->session()->forget(['gearsense_user', 'gearsense_username', 'gearsense_role', 'gearsense_user_id']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
