<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelemetryController;

/*
|--------------------------------------------------------------------------
| Gearsense IoT & Telemetry API Routes
|--------------------------------------------------------------------------
| Endpoint komunikasi untuk pengiriman data telemetri dari mikrokontroler ESP32
| dan sensor ADXL345 ke backend web Gearsense sesuai spesifikasi Bab IV.
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\DeviceController;

// Endpoint IoT Terproteksi X-API-KEY Perangkat ESP32
Route::middleware('gearsense.iot_key')->group(function () {
    // Endpoint penerimaan data telemetri getaran dari node ESP32 (HTTP POST JSON)
    Route::post('/telemetry', [TelemetryController::class, 'store'])
        ->withoutMiddleware('throttle:api')
        ->name('api.telemetry.store');

    // Alias v1 untuk kompabilitas firmware mikrokontroler
    Route::post('/v1/telemetry', [TelemetryController::class, 'store'])
        ->withoutMiddleware('throttle:api');

    // Endpoint untuk polling telemetri terkini (jika diakses oleh klien IoT dengan API Key)
    Route::get('/telemetry/latest', [TelemetryController::class, 'latest'])
        ->withoutMiddleware('throttle:api')
        ->name('api.telemetry.latest');

    // Endpoint instruksi dua arah untuk dibaca oleh ESP32 (kontrol motor & status)
    Route::get('/device/command', [DeviceController::class, 'getCommand'])->name('api.device.command');
});