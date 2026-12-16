<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceNode;
use App\Models\VibrationTelemetry;
use App\Models\IncidentLog;
use App\Models\SecurityAuditLog;
use App\Services\SensorTestTimerService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class DeviceController extends Controller
{
    /**
     * Helper: cek status koneksi real-time untuk sebuah node ESP32.
     */
    protected function resolveNodeRuntimeStatus(DeviceNode $node): array
    {
        $cached = Cache::get('latest_gearsense_telemetry_' . $node->node_code);
        $isOnline = false;
        $diffSeconds = 999;

        if ($cached && isset($cached['cached_at'])) {
            $diffSeconds = microtime(true) - (float) $cached['cached_at'];
            $isOnline = ($diffSeconds <= 2.5);
        } elseif ($node->last_heartbeat_at) {
            $diffSeconds = Carbon::now()->diffInSeconds($node->last_heartbeat_at);
            $isOnline = ($diffSeconds <= 3);
        } else {
            $latestRow = VibrationTelemetry::where('node_code', $node->node_code)
                ->orderBy('id', 'desc')
                ->first();
            if ($latestRow && $latestRow->recorded_at) {
                $diffSeconds = Carbon::now()->diffInSeconds($latestRow->recorded_at);
                $isOnline = ($diffSeconds <= 3);
            }
        }

        return [
            'is_online'    => $isOnline,
            'status'       => $isOnline ? 'ONLINE' : 'OFFLINE',
            'diff_seconds' => round($diffSeconds, 2),
        ];
    }

    /**
     * Tampilkan Halaman Manajemen Perangkat ESP32 (GET /manajemen-esp)
     */
    public function espManagement()
    {
        try {
            $nodes = DeviceNode::orderBy('id', 'asc')->get();
            $telemetryCounts = VibrationTelemetry::selectRaw('node_code, COUNT(*) as total, MAX(recorded_at) as last_recorded_at')
                ->groupBy('node_code')
                ->get()
                ->keyBy('node_code');

            $incidentCounts = IncidentLog::selectRaw('node_code, COUNT(*) as total')
                ->groupBy('node_code')
                ->pluck('total', 'node_code');
        } catch (\Throwable $e) {
            $nodes = collect([]);
            $telemetryCounts = collect([]);
            $incidentCounts = collect([]);
        }

        $onlineCount = 0;
        $offlineCount = 0;
        $totalTelemetries = 0;
        $nodeOnlineMap = [];

        foreach ($nodes as $node) {
            $runtime = $this->resolveNodeRuntimeStatus($node);
            $node->runtime_online = $runtime['is_online'];
            $node->runtime_status = $runtime['status'];
            $nodeOnlineMap[$node->node_code] = $runtime['is_online'];
            $stat = $telemetryCounts->get($node->node_code);
            $node->telemetry_count = $stat ? (int) $stat->total : 0;
            $node->last_telemetry_at = $stat && $stat->last_recorded_at
                ? Carbon::parse($stat->last_recorded_at)->setTimezone('Asia/Jakarta')
                : ($node->last_heartbeat_at ? $node->last_heartbeat_at->copy()->setTimezone('Asia/Jakarta') : null);
            $node->incident_count = (int) ($incidentCounts->get($node->node_code) ?? 0);

            if ($node->runtime_online) {
                $onlineCount++;
            } else {
                $offlineCount++;
            }
            $totalTelemetries += $node->telemetry_count;
        }

        $timerService = new SensorTestTimerService();
        $sensorTimers = !empty($nodeOnlineMap) ? $timerService->getStatesForNodes($nodeOnlineMap) : [];
        foreach ($nodes as $node) {
            $codeKey = strtoupper(trim($node->node_code));
            $node->test_timer = $sensorTimers[$codeKey] ?? $timerService->getState($node->node_code, $node->runtime_online);
        }

        // Saran kode node berikutnya (contoh: ESP32-GEARSENSE-02)
        $nextNumber = 1;
        while (DeviceNode::where('node_code', 'ESP32-GEARSENSE-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT))->exists()) {
            $nextNumber++;
        }
        $suggestedNodeCode = 'ESP32-GEARSENSE-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return view('manajemen-esp', compact(
            'nodes',
            'onlineCount',
            'offlineCount',
            'totalTelemetries',
            'suggestedNodeCode'
        ));
    }

    /**
     * Endpoint Real-Time Status Semua Node ESP32 (GET /manajemen-esp/live-status)
     */
    public function espLiveStatus()
    {
        try {
            $nodes = DeviceNode::orderBy('id', 'asc')->get();
            $telemetryCounts = VibrationTelemetry::selectRaw('node_code, COUNT(*) as total, MAX(recorded_at) as last_recorded_at')
                ->groupBy('node_code')
                ->get()
                ->keyBy('node_code');

            $onlineCount = 0;
            $offlineCount = 0;
            $totalTelemetries = 0;
            $items = [];
            $nodeOnlineMap = [];
            $nodeStats = [];

            foreach ($nodes as $node) {
                $runtime = $this->resolveNodeRuntimeStatus($node);
                $nodeOnlineMap[$node->node_code] = $runtime['is_online'];
                $nodeStats[$node->id] = $runtime;
            }

            $timerService = new SensorTestTimerService();
            $sensorTimers = !empty($nodeOnlineMap) ? $timerService->getStatesForNodes($nodeOnlineMap) : [];

            foreach ($nodes as $node) {
                $runtime = $nodeStats[$node->id];
                $stat = $telemetryCounts->get($node->node_code);
                $count = $stat ? (int) $stat->total : 0;
                $lastAt = $stat && $stat->last_recorded_at
                    ? Carbon::parse($stat->last_recorded_at)->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') . ' WIB'
                    : ($node->last_heartbeat_at ? $node->last_heartbeat_at->copy()->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') . ' WIB' : 'Belum ada data');

                if ($runtime['is_online']) {
                    $onlineCount++;
                } else {
                    $offlineCount++;
                }
                $totalTelemetries += $count;

                $codeKey = strtoupper(trim($node->node_code));
                $items[] = [
                    'id'              => $node->id,
                    'node_code'       => $node->node_code,
                    'ip_address'      => $node->ip_address ?: '-',
                    'is_online'       => $runtime['is_online'],
                    'status'          => $runtime['status'],
                    'telemetry_count' => $count,
                    'last_active'     => $lastAt,
                    'test_timer'      => $sensorTimers[$codeKey] ?? $timerService->getState($node->node_code, $runtime['is_online']),
                ];
            }

            return response()->json([
                'success'           => true,
                'total_nodes'       => $nodes->count(),
                'online_count'      => $onlineCount,
                'offline_count'     => $offlineCount,
                'total_telemetries' => $totalTelemetries,
                'nodes'             => $items,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Kontrol Reset Sesi Waktu Pengujian Per Sensor (POST /sensor-timer/action)
     */
    public function sensorTimerAction(Request $request)
    {
        $validated = $request->validate([
            'node_code' => 'required|string|max:50',
            'action'    => 'required|string|in:reset',
        ]);

        $nodeCode = strtoupper(trim($validated['node_code']));
        $action = $validated['action'];

        $isOnline = false;
        $cached = Cache::get('latest_gearsense_telemetry_' . $nodeCode);
        if ($cached && isset($cached['cached_at'])) {
            $isOnline = ((microtime(true) - (float) $cached['cached_at']) <= 2.5);
        } else {
            try {
                $node = DeviceNode::where('node_code', $nodeCode)->first();
                if ($node) {
                    $isOnline = $this->resolveNodeRuntimeStatus($node)['is_online'];
                }
            } catch (\Throwable $e) {}
        }

        $timerService = new SensorTestTimerService();
        $timer = $timerService->reset($nodeCode, $isOnline);

        return response()->json([
            'success' => true,
            'action'  => $action,
            'timer'   => $timer,
        ]);
    }

    /**
     * Tambah Node ESP32 Baru (POST /manajemen-esp/nodes)
     */
    public function storeEsp(Request $request)
    {
        $request->merge([
            'node_code' => strtoupper(trim((string) $request->input('node_code'))),
        ]);

        $validated = $request->validate([
            'node_code'        => 'required|string|max:50|regex:/^[A-Z0-9\-_]+$/|unique:device_nodes,node_code',
            'node_name'        => 'required|string|max:255',
            'sensor_model'     => 'nullable|string|max:255',
            'i2c_address'      => 'nullable|string|max:20',
            'ip_address'       => 'nullable|string|max:45',
            'mac_address'      => 'nullable|string|max:30',
            'firmware_version' => 'nullable|string|max:50',
            'motor_speed_rpm'  => 'nullable|integer|min:0|max:10000',
        ], [
            'node_code.required' => 'Kode Node ESP32 wajib diisi.',
            'node_code.regex'    => 'Kode Node hanya boleh berisi huruf kapital, angka, strip (-), atau garis bawah (_).',
            'node_code.unique'   => 'Kode Node ini sudah terdaftar. Gunakan kode lain.',
            'node_name.required' => 'Nama Unit / Lokasi Mesin wajib diisi.',
        ]);

        $node = DeviceNode::create([
            'node_code'         => $validated['node_code'],
            'node_name'         => trim($validated['node_name']),
            'sensor_model'      => trim($validated['sensor_model'] ?? '') ?: 'ADXL345 Tri-Axis Digital Accelerometer',
            'i2c_address'       => trim($validated['i2c_address'] ?? '') ?: 'SPI (CS:5)',
            'ip_address'        => trim($validated['ip_address'] ?? '') ?: null,
            'mac_address'       => trim($validated['mac_address'] ?? '') ?: null,
            'firmware_version'  => trim($validated['firmware_version'] ?? '') ?: 'v1.4.2-esp32',
            'connection_status' => 'STANDBY',
            'motor_state'       => 'STOPPED',
            'motor_speed_rpm'   => (int) ($validated['motor_speed_rpm'] ?? 1450),
            'motor_speed_pwm'   => 0,
        ]);

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'ESP_NODE_CREATE',
                'severity'    => 'INFO',
                'description' => 'Menambahkan perangkat node ESP32 baru: ' . $node->node_code . ' (' . $node->node_name . ').',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'payload_json'=> ['node_id' => $node->id, 'node_code' => $node->node_code],
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'Node ESP32 ' . $node->node_code . ' berhasil ditambahkan.',
            'data'    => $node,
        ], 201);
    }

    /**
     * Perbarui Data Node ESP32 (POST /manajemen-esp/nodes/{id})
     */
    public function updateEsp(Request $request, $id)
    {
        $node = DeviceNode::findOrFail($id);
        $oldCode = $node->node_code;

        $request->merge([
            'node_code' => strtoupper(trim((string) $request->input('node_code'))),
        ]);

        $validated = $request->validate([
            'node_code'        => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-_]+$/', Rule::unique('device_nodes', 'node_code')->ignore($node->id)],
            'node_name'        => 'required|string|max:255',
            'sensor_model'     => 'nullable|string|max:255',
            'i2c_address'      => 'nullable|string|max:20',
            'ip_address'       => 'nullable|string|max:45',
            'mac_address'      => 'nullable|string|max:30',
            'firmware_version' => 'nullable|string|max:50',
            'motor_speed_rpm'  => 'nullable|integer|min:0|max:10000',
        ], [
            'node_code.regex'  => 'Kode Node hanya boleh berisi huruf kapital, angka, strip (-), atau garis bawah (_).',
            'node_code.unique' => 'Kode Node ini sudah digunakan perangkat lain.',
        ]);

        DB::transaction(function () use ($node, $validated, $oldCode) {
            $newCode = $validated['node_code'];

            $updateData = [
                'node_code'        => $newCode,
                'node_name'        => trim($validated['node_name']),
                'sensor_model'     => trim($validated['sensor_model'] ?? '') ?: $node->sensor_model,
                'i2c_address'      => trim($validated['i2c_address'] ?? '') ?: $node->i2c_address,
                'firmware_version' => trim($validated['firmware_version'] ?? '') ?: $node->firmware_version,
                'motor_speed_rpm'  => isset($validated['motor_speed_rpm']) ? (int) $validated['motor_speed_rpm'] : $node->motor_speed_rpm,
            ];

            if (array_key_exists('ip_address', $validated)) {
                $updateData['ip_address'] = trim($validated['ip_address'] ?? '') ?: null;
            }
            if (array_key_exists('mac_address', $validated)) {
                $updateData['mac_address'] = trim($validated['mac_address'] ?? '') ?: null;
            }

            $node->update($updateData);

            if ($oldCode !== $newCode) {
                VibrationTelemetry::where('node_code', $oldCode)->update(['node_code' => $newCode]);
                IncidentLog::where('node_code', $oldCode)->update(['node_code' => $newCode]);
                Cache::forget('latest_gearsense_telemetry_' . $oldCode);
            }
        });

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'ESP_NODE_UPDATE',
                'severity'    => 'INFO',
                'description' => 'Memperbarui konfigurasi node ESP32: ' . $node->node_code . ' (' . $node->node_name . ').',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'Konfigurasi node ' . $node->node_code . ' berhasil diperbarui.',
            'data'    => $node,
        ]);
    }

    /**
     * Hapus / Kurangi Satu Node ESP32 (DELETE /manajemen-esp/nodes/{id})
     */
    public function destroyEsp(Request $request, $id)
    {
        $node = DeviceNode::findOrFail($id);
        $deleteTelemetry = filter_var($request->input('delete_telemetry', false), FILTER_VALIDATE_BOOLEAN);
        $nodeCode = $node->node_code;
        $nodeName = $node->node_name;

        DB::transaction(function () use ($node, $nodeCode, $deleteTelemetry) {
            if ($deleteTelemetry) {
                VibrationTelemetry::where('node_code', $nodeCode)->delete();
                IncidentLog::where('node_code', $nodeCode)->delete();
            }
            $node->delete();
        });

        Cache::forget('latest_gearsense_telemetry_' . $nodeCode);

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'ESP_NODE_DELETE',
                'severity'    => 'WARNING',
                'description' => 'Menghapus perangkat node ESP32: ' . $nodeCode . ' (' . $nodeName . ')' . ($deleteTelemetry ? ' beserta riwayat telemetrinya.' : '.'),
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'Node ESP32 ' . $nodeCode . ' berhasil dihapus dari sistem.',
        ]);
    }

    /**
     * Hapus / Kurangi Beberapa Node ESP32 Sekaligus (POST /manajemen-esp/nodes/bulk-delete)
     */
    public function bulkDestroyEsp(Request $request)
    {
        $validated = $request->validate([
            'ids'              => 'required|array|min:1',
            'ids.*'            => 'integer',
            'delete_telemetry' => 'nullable|boolean',
        ]);

        $nodes = DeviceNode::whereIn('id', $validated['ids'])->get();
        if ($nodes->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada perangkat ESP32 yang ditemukan untuk dihapus.',
            ], 404);
        }

        $deleteTelemetry = filter_var($validated['delete_telemetry'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $deletedCodes = $nodes->pluck('node_code')->toArray();

        DB::transaction(function () use ($nodes, $deletedCodes, $deleteTelemetry) {
            if ($deleteTelemetry) {
                VibrationTelemetry::whereIn('node_code', $deletedCodes)->delete();
                IncidentLog::whereIn('node_code', $deletedCodes)->delete();
            }
            DeviceNode::whereIn('id', $nodes->pluck('id'))->delete();
        });

        foreach ($deletedCodes as $code) {
            Cache::forget('latest_gearsense_telemetry_' . $code);
        }

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'ESP_NODE_BULK_DELETE',
                'severity'    => 'WARNING',
                'description' => 'Menghapus ' . count($deletedCodes) . ' perangkat ESP32 (' . implode(', ', $deletedCodes) . ').',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => count($deletedCodes) . ' perangkat ESP32 berhasil dihapus dari sistem.',
            'deleted' => $deletedCodes,
        ]);
    }

    /**
     * Endpoint Perintah untuk ESP32 (GET /api/device/command)
     */
    public function getCommand(Request $request)
    {
        $nodeCode = $request->query('node_code', 'ESP32-GEARSENSE-01');
        $device = DeviceNode::where('node_code', $nodeCode)->first();

        return response()->json([
            'success'         => true,
            'node_code'       => $nodeCode,
            'motor_state'     => $device->motor_state ?? 'STOPPED',
            'motor_speed_pwm' => $device->motor_speed_pwm ?? 0,
            'emergency_stop'  => ($device->motor_state ?? '') === 'EMERGENCY_STOP',
        ]);
    }
    /**
     * Tampilkan Halaman Kontrol Perangkat
     */
    public function index()
    {
        try {
            $device = DeviceNode::firstOrCreate(
                ['node_code' => 'ESP32-GEARSENSE-01'],
                [
                    'node_name'         => 'Node Sensor Utama Konveyor',
                    'ip_address'        => '192.168.1.105',
                    'mac_address'       => '34:85:18:9B:4C:D8',
                    'connection_status' => 'ONLINE',
                    'i2c_address'       => 'SPI (CS:5)',
                    'motor_state'       => 'RUNNING',
                    'motor_speed_pwm'   => 180,
                    'motor_speed_rpm'   => 1250,
                    'last_heartbeat_at' => Carbon::now(),
                ]
            );
        } catch (\Throwable $e) {
            $device = null;
        }

        return view('kontrol-perangkat', compact('device'));
    }

    /**
     * Tampilkan Halaman Status Sensor & Node Hardware
     */
    public function statusSensor()
    {
        try {
            $device = DeviceNode::firstOrCreate(
                ['node_code' => 'ESP32-GEARSENSE-01'],
                [
                    'node_name'         => 'Node Sensor Utama Konveyor',
                    'ip_address'        => '192.168.1.105',
                    'mac_address'       => '34:85:18:9B:4C:D8',
                    'connection_status' => 'ONLINE',
                    'i2c_address'       => 'SPI (CS:5)',
                    'motor_state'       => 'RUNNING',
                    'motor_speed_pwm'   => 180,
                    'motor_speed_rpm'   => 1250,
                    'last_heartbeat_at' => Carbon::now(),
                ]
            );
        } catch (\Throwable $e) {
            $device = null;
        }

        return view('status-sensor', compact('device'));
    }

    /**
     * Kontrol Saklar Motor Konveyor (POST /device/motor)
     */
    public function toggleMotor(Request $request)
    {
        $device = DeviceNode::firstOrCreate(['node_code' => 'ESP32-GEARSENSE-01']);
        $action = $request->input('action', 'toggle'); // start, stop, toggle

        if ($action === 'start') {
            $device->motor_state = 'RUNNING';
            $pwm = $device->motor_speed_pwm > 0 ? $device->motor_speed_pwm : 180;
            $device->motor_speed_pwm = $pwm;
            $device->motor_speed_rpm = (int) round(($pwm / 255) * 1700);
        } elseif ($action === 'stop') {
            $device->motor_state = 'STOPPED';
            $device->motor_speed_rpm = 0;
        } else {
            if ($device->motor_state === 'RUNNING') {
                $device->motor_state = 'STOPPED';
                $device->motor_speed_rpm = 0;
            } else {
                $device->motor_state = 'RUNNING';
                $pwm = $device->motor_speed_pwm > 0 ? $device->motor_speed_pwm : 180;
                $device->motor_speed_pwm = $pwm;
                $device->motor_speed_rpm = (int) round(($pwm / 255) * 1700);
            }
        }

        $device->save();

        // Audit Log
        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'DEVICE_MOTOR_CONTROL',
                'severity'    => 'INFO',
                'description' => 'Perintah motor konveyor diubah menjadi: ' . $device->motor_state . ' (' . $device->motor_speed_rpm . ' RPM).',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'payload_json'=> ['motor_state' => $device->motor_state, 'rpm' => $device->motor_speed_rpm],
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success'      => true,
            'motor_state'  => $device->motor_state,
            'motor_status' => $device->motor_state,
            'speed_rpm'    => $device->motor_speed_rpm,
            'message'      => 'Status motor konveyor berhasil diubah menjadi ' . $device->motor_state . '.',
        ]);
    }

    /**
     * Atur Kecepatan Motor PWM (POST /device/speed)
     */
    public function updateSpeed(Request $request)
    {
        $request->validate([
            'speed' => 'required|integer|min:0|max:255',
        ]);

        $device = DeviceNode::firstOrCreate(['node_code' => 'ESP32-GEARSENSE-01']);
        $pwm = (int) $request->speed;
        $device->motor_speed_pwm = $pwm;
        if ($device->motor_state === 'RUNNING') {
            $device->motor_speed_rpm = (int) round(($pwm / 255) * 1700);
        } else {
            $device->motor_speed_rpm = 0;
        }
        $device->save();

        return response()->json([
            'success'   => true,
            'speed_pwm' => $device->motor_speed_pwm,
            'speed_rpm' => $device->motor_speed_rpm,
            'message'   => 'Kecepatan motor konveyor diperbarui: ' . $device->motor_speed_pwm . ' PWM (~' . $device->motor_speed_rpm . ' RPM).',
        ]);
    }

    /**
     * Tombol Penghentian Darurat (Emergency Stop) (POST /device/emergency-stop)
     */
    public function emergencyStop(Request $request)
    {
        $device = DeviceNode::firstOrCreate(['node_code' => 'ESP32-GEARSENSE-01']);
        $device->motor_state = 'STOPPED';
        $device->motor_speed_pwm = 0;
        $device->motor_speed_rpm = 0;
        $device->save();

        // Catat Insiden Kritis di Audit Log
        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'EMERGENCY_STOP',
                'severity'    => 'DANGER',
                'description' => 'TOMBOL EMERGENCY STOP DITEKAN! Motor konveyor dihentikan paksa ke 0 PWM.',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'payload_json'=> ['action' => 'emergency_trip', 'source' => 'web_dashboard'],
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'PENGHENTIAN DARURAT DIAKTIFKAN: Motor konveyor telah dihentikan secara instan.',
            'device'  => $device,
        ]);
    }

    /**
     * Atur Frekuensi Sampling Sensor (POST /device/sampling-rate)
     */
    public function setSamplingRate(Request $request)
    {
        $device = DeviceNode::firstOrCreate(['node_code' => 'ESP32-GEARSENSE-01']);
        $rate = (int) $request->input('rate', 200);

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'SAMPLING_RATE_UPDATE',
                'severity'    => 'INFO',
                'description' => 'Frekuensi sampling telemetri ADXL345 disetel ke ' . $rate . ' Hz.',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'rate'    => $rate,
            'message' => 'Frekuensi sampling ADXL345 diperbarui menjadi ' . $rate . ' Hz.',
        ]);
    }

    /**
     * Reboot Perangkat ESP32 (POST /device/reboot)
     */
    public function reboot(Request $request)
    {
        $device = DeviceNode::firstOrCreate(['node_code' => 'ESP32-GEARSENSE-01']);
        $device->connection_status = 'STANDBY';
        $device->save();

        try {
            SecurityAuditLog::create([
                'user_id'     => session('gearsense_user_id'),
                'username'    => session('gearsense_username', 'admin'),
                'event_type'  => 'DEVICE_REBOOT',
                'severity'    => 'WARNING',
                'description' => 'Perintah restart lunak (soft reboot) dikirimkan ke modul ESP32.',
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {}

        return response()->json([
            'success' => true,
            'message' => 'Perintah soft restart telah dikirimkan ke modul ESP32-GEARSENSE-01.',
        ]);
    }
}
