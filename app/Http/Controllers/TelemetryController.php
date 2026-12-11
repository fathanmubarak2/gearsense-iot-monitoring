<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VibrationTelemetry;
use App\Models\DeviceNode;
use App\Models\IncidentLog;
use App\Models\TelegramConfig;
use App\Models\TelegramRecipient;
use App\Models\SecurityAuditLog;
use App\Services\SensorTestTimerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TelemetryController extends Controller
{
    /**
     * Endpoint API Penerimaan Telemetri dari ESP32 (POST /api/telemetry)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'node_code'         => 'nullable|string|max:50',
            'node_id'           => 'nullable|string|max:50', // alias
            'raw_x'             => 'nullable|numeric',
            'raw_y'             => 'nullable|numeric',
            'raw_z'             => 'nullable|numeric',
            'p2p_x'             => 'nullable|numeric',
            'p2p_y'             => 'nullable|numeric',
            'p2p_z'             => 'nullable|numeric',
            'wamp_z'            => 'nullable|numeric',
            'wamp_y'            => 'nullable|numeric',
            'rms_z'             => 'nullable|numeric',
            'kurtosis_z'        => 'nullable|numeric',
            'skewness_z'        => 'nullable|numeric',
            'condition'         => 'nullable|string|max:30', // NORMAL, SCORING, DAMAGED
            'confidence_score'  => 'nullable|numeric',
            'fis_score'         => 'nullable|numeric',
            'sampling_rate_hz'  => 'nullable|integer',
            'recorded_at'       => 'nullable|date',
            'motor_pwm'         => 'nullable|integer',
            'motor_running'     => 'nullable|boolean',
        ]);

        $nodeCode = $validated['node_code'] ?? $validated['node_id'] ?? 'ESP32-GEARSENSE-01';

        // Normalisasi status kondisi
        $condRaw = strtoupper($validated['condition'] ?? 'NORMAL');
        if (strpos($condRaw, 'TERKIKIS') !== false || strpos($condRaw, 'SCOR') !== false) {
            $condition = 'SCORING';
        } elseif (strpos($condRaw, 'RUSAK') !== false || strpos($condRaw, 'DAMAG') !== false) {
            $condition = 'DAMAGED';
        } else {
            $condition = 'NORMAL';
        }

        $recordedAt = isset($validated['recorded_at']) ? Carbon::parse($validated['recorded_at'])->setTimezone('Asia/Jakarta') : Carbon::now('Asia/Jakarta');

        // 1. Simpan ke database vibration_telemetries (data mentah tidak dikirim/disimpan dari ESP32)
        $telemetry = VibrationTelemetry::create([
            'node_code'         => $nodeCode,
            'raw_x'             => $validated['raw_x'] ?? 0.0,
            'raw_y'             => $validated['raw_y'] ?? 0.0,
            'raw_z'             => $validated['raw_z'] ?? 0.0,
            'p2p_x'             => $validated['p2p_x'] ?? 0.0,
            'p2p_y'             => $validated['p2p_y'] ?? 0.0,
            'p2p_z'             => $validated['p2p_z'] ?? 0.0,
            'wamp_z'            => $validated['wamp_z'] ?? 0.0,
            'wamp_y'            => $validated['wamp_y'] ?? 0.0,
            'rms_z'             => $validated['rms_z'] ?? 0.0,
            'kurtosis_z'        => $validated['kurtosis_z'] ?? 0.0,
            'skewness_z'        => $validated['skewness_z'] ?? 0.0,
            'condition'         => $condition,
            'confidence_score'  => $validated['confidence_score'] ?? 95.0,
            'fis_score'         => $validated['fis_score'] ?? 40.0,
            'sampling_rate_hz'  => $validated['sampling_rate_hz'] ?? 50, // Standar Resmi Dokumen TA: 50 Hz
            'recorded_at'       => $recordedAt,
        ]);

        // 2. Perbarui Device Node heartbeat
        try {
            $device = DeviceNode::firstOrNew(['node_code' => $nodeCode]);
            if (!$device->exists && empty($device->node_name)) {
                $device->node_name = 'Node Sensor ' . $nodeCode;
            }
            $device->connection_status = 'ONLINE';
            $device->ip_address = $request->ip() ?: ($device->ip_address ?? '192.168.1.105');
            $device->last_heartbeat_at = Carbon::now();
            if (isset($validated['motor_pwm'])) {
                $device->motor_speed_pwm = $validated['motor_pwm'];
            }
            if (isset($validated['motor_running'])) {
                $device->motor_state = $validated['motor_running'] ? 'RUNNING' : 'STOPPED';
            }
            $device->save();
        } catch (\Throwable $e) {}

        // 3. Tangani Anomali & Insiden jika terjadi Scoring / Damaged (Debounced agar tidak blocking)
        if (in_array($condition, ['SCORING', 'DAMAGED'])) {
            $lastIncidentKey = 'last_incident_' . $nodeCode . '_' . $condition;
            $lastLogged = Cache::get($lastIncidentKey);
            if (!$lastLogged || (now()->timestamp - $lastLogged > 30)) {
                Cache::put($lastIncidentKey, now()->timestamp, 60);
                $this->handleIncidentDetection($nodeCode, $condition, $telemetry);
            }
        }

        // 4. Catat tick waktu pengujian per sensor & update Cache kilat
        $timerService = new SensorTestTimerService();
        $testTimer = $timerService->recordTelemetryPing($nodeCode);

        $nowTimestamp = microtime(true);
        $clientIp = $request->ip() ?: ($device->ip_address ?? '192.168.100.8');
        $latestPayload = [
            'timestamp'         => $recordedAt->toIso8601String(),
            'formatted_time'    => $recordedAt->format('H:i:s'),
            'node_id'           => $nodeCode,
            'node_code'         => $nodeCode,
            'ip_address'        => $clientIp,
            'condition'         => $condition,
            'wamp_z'            => (float)($telemetry->wamp_z ?? 0),
            'p2p_z'             => (float)($telemetry->p2p_z ?? 0),
            'wamp_y'            => (float)($telemetry->wamp_y ?? 0),
            'fis_score'         => (float)($telemetry->fis_score ?? 0),
            'confidence_score'  => (float)($telemetry->confidence_score ?? 0),
            'sampling_rate_hz'  => (int)($telemetry->sampling_rate_hz ?? 50),
            'anomalies_today'   => VibrationTelemetry::whereDate('recorded_at', Carbon::today())->whereIn('condition', ['SCORING', 'DAMAGED'])->count(),
            'status'            => 'ONLINE',
            'is_online'         => true,
            'cached_at'         => $nowTimestamp,
            'test_timer'        => $testTimer,
        ];
        Cache::put('latest_gearsense_telemetry', $latestPayload, now()->addMinutes(10));
        Cache::put('latest_gearsense_telemetry_' . $nodeCode, $latestPayload, now()->addMinutes(10));

        return response()->json([
            'status'         => 'success',
            'message'        => 'Data telemetri berhasil disimpan ke database Gearsense',
            'device_command' => [
                'motor_state'     => $device->motor_state ?? 'STOPPED',
                'motor_speed_pwm' => $device->motor_speed_pwm ?? 0,
                'emergency_stop'  => ($device->motor_state ?? '') === 'EMERGENCY_STOP',
            ],
            'data'           => $latestPayload,
        ], 201);
    }

    /**
     * Helper: cek status online & timer pengujian seluruh node ESP32 terdaftar.
     *
     * @return array{timers: array<string, array>, online_map: array<string, bool>}
     */
    protected function resolveAllSensorTimers(?string $extraNodeCode = null, ?bool $extraOnline = null): array
    {
        $onlineMap = [];
        try {
            $codes = DeviceNode::pluck('node_code')->toArray();
        } catch (\Throwable $e) {
            $codes = [];
        }

        if ($extraNodeCode !== null && $extraNodeCode !== '') {
            $codes[] = $extraNodeCode;
        }
        if (empty($codes)) {
            $codes[] = 'ESP32-GEARSENSE-01';
        }

        foreach (array_unique($codes) as $code) {
            $nodeCached = Cache::get('latest_gearsense_telemetry_' . $code);
            $nodeOnline = false;
            if ($nodeCached && isset($nodeCached['cached_at'])) {
                $nodeOnline = ((microtime(true) - (float) $nodeCached['cached_at']) <= 2.5);
            }
            if ($extraNodeCode !== null && strcasecmp($code, $extraNodeCode) === 0 && $extraOnline !== null) {
                $nodeOnline = $extraOnline;
            }
            $onlineMap[$code] = $nodeOnline;
        }

        $timerService = new SensorTestTimerService();
        $timers = $timerService->getStatesForNodes($onlineMap);

        return ['timers' => $timers, 'online_map' => $onlineMap];
    }

    /**
     * Helper: status koneksi online untuk node spesifik (atau global jika ALL).
     */
    protected function resolveNodeOnlineState(?string $selectedNode = null): bool
    {
        $filterByNode = ($selectedNode !== null && $selectedNode !== '' && strtoupper($selectedNode) !== 'ALL');
        $cacheKey = $filterByNode ? ('latest_gearsense_telemetry_' . $selectedNode) : 'latest_gearsense_telemetry';
        $cached = Cache::get($cacheKey);

        if ($cached && isset($cached['cached_at'])) {
            return ((microtime(true) - (float) $cached['cached_at']) <= 2.5);
        }

        $rowQuery = VibrationTelemetry::orderBy('id', 'desc');
        if ($filterByNode) {
            $rowQuery->where('node_code', $selectedNode);
        }
        $latestRow = $rowQuery->first();
        if ($latestRow && $latestRow->recorded_at) {
            return (Carbon::now()->diffInSeconds($latestRow->recorded_at) <= 3);
        }

        return false;
    }

    /**
     * Endpoint Polling Telemetri Terkini (GET /api/telemetry/latest)
     * Respon super kilat via In-Memory Cache RAM (<1ms) untuk mencegah bottleneck antrean server
     */
    public function latest(Request $request)
    {
        $requestedNode = trim((string) $request->query('node_code', ''));
        $filterByNode = ($requestedNode !== '' && strtoupper($requestedNode) !== 'ALL');
        $cacheKey = $filterByNode ? ('latest_gearsense_telemetry_' . $requestedNode) : 'latest_gearsense_telemetry';

        $cached = Cache::get($cacheKey);

        $anomalyQuery = VibrationTelemetry::whereDate('recorded_at', Carbon::today())
            ->whereIn('condition', ['SCORING', 'DAMAGED']);
        if ($filterByNode) {
            $anomalyQuery->where('node_code', $requestedNode);
        }

        if ($cached && isset($cached['cached_at'])) {
            $diffSeconds = microtime(true) - (float)$cached['cached_at'];
            $isOnline = ($diffSeconds <= 2.5);

            $cached['diff_seconds'] = round($diffSeconds, 2);
            $cached['is_online']    = $isOnline;
            $cached['status']       = $isOnline ? 'ONLINE' : 'OFFLINE';
            $cached['anomalies_today'] = $anomalyQuery->count();
            if (!$isOnline) {
                $cached['condition'] = 'OFFLINE';
            }

            $activeCode = $filterByNode ? $requestedNode : ($cached['node_code'] ?? 'ESP32-GEARSENSE-01');
            $timerMeta = $this->resolveAllSensorTimers($activeCode, $isOnline);
            $activeKey = strtoupper(trim($activeCode));
            $cached['sensor_timers'] = $timerMeta['timers'];
            $cached['test_timer'] = $timerMeta['timers'][$activeKey] ?? (new SensorTestTimerService())->getState($activeCode, $isOnline);

            return response()->json($cached);
        }

        $anomaliesToday = $anomalyQuery->count();

        // Fallback jika cache kosong: Baca dari database
        $rowQuery = VibrationTelemetry::orderBy('id', 'desc');
        if ($filterByNode) {
            $rowQuery->where('node_code', $requestedNode);
        }
        $latestRow = $rowQuery->first();
        $diffSeconds = 999;
        $isOnline = false;

        if ($latestRow && $latestRow->recorded_at) {
            $diffSeconds = Carbon::now()->diffInSeconds($latestRow->recorded_at);
            $isOnline = ($diffSeconds <= 3);
        }

        $device = $filterByNode
            ? DeviceNode::where('node_code', $requestedNode)->first()
            : ($latestRow ? DeviceNode::where('node_code', $latestRow->node_code)->first() : DeviceNode::first());
        $nodeIp = $device ? ($device->ip_address ?? '-') : '-';

        $activeCode = $filterByNode ? $requestedNode : ($latestRow ? $latestRow->node_code : ($device ? $device->node_code : 'ESP32-GEARSENSE-01'));
        $timerMeta = $this->resolveAllSensorTimers($activeCode, $isOnline);
        $activeKey = strtoupper(trim($activeCode));
        $activeTimer = $timerMeta['timers'][$activeKey] ?? (new SensorTestTimerService())->getState($activeCode, $isOnline);

        if ($latestRow) {
            return response()->json([
                'timestamp'         => $latestRow->recorded_at ? $latestRow->recorded_at->toIso8601String() : now()->toIso8601String(),
                'formatted_time'    => $latestRow->recorded_at ? $latestRow->recorded_at->format('H:i:s') : now()->format('H:i:s'),
                'node_id'           => $latestRow->node_code,
                'node_code'         => $latestRow->node_code,
                'ip_address'        => $nodeIp,
                'condition'         => $isOnline ? $latestRow->condition : 'OFFLINE',
                'wamp_z'            => $isOnline ? (float)$latestRow->wamp_z : 0.0,
                'p2p_z'             => $isOnline ? (float)$latestRow->p2p_z : 0.0,
                'wamp_y'            => $isOnline ? (float)$latestRow->wamp_y : 0.0,
                'fis_score'         => $isOnline ? (float)$latestRow->fis_score : 0.0,
                'confidence_score'  => $isOnline ? (float)$latestRow->confidence_score : 0.0,
                'sampling_rate_hz'  => 50,
                'anomalies_today'   => $anomaliesToday,
                'status'            => $isOnline ? 'ONLINE' : 'OFFLINE',
                'is_online'         => $isOnline,
                'diff_seconds'      => $diffSeconds,
                'test_timer'        => $activeTimer,
                'sensor_timers'     => $timerMeta['timers'],
            ]);
        }

        return response()->json([
            'status'          => 'OFFLINE',
            'is_online'       => false,
            'node_code'       => $activeCode,
            'ip_address'      => $nodeIp,
            'condition'       => 'STANDBY',
            'wamp_z'          => 0.0,
            'p2p_z'           => 0.0,
            'wamp_y'          => 0.0,
            'fis_score'       => 0.0,
            'diff_seconds'    => 999,
            'anomalies_today' => $anomaliesToday,
            'test_timer'      => $activeTimer,
            'sensor_timers'   => $timerMeta['timers'],
        ]);
    }

    /**
     * Halaman Riwayat Pengukuran (GET /riwayat-pengukuran)
     */
    public function historyView(Request $request)
    {
        $selectedNode = trim((string) $request->query('node_code', 'ALL'));
        if ($selectedNode === '') {
            $selectedNode = 'ALL';
        }
        $filterByNode = (strtoupper($selectedNode) !== 'ALL');

        try {
            $deviceNodes = DeviceNode::orderBy('id', 'asc')->get();
        } catch (\Throwable $e) {
            $deviceNodes = collect([]);
        }

        try {
            $range = $request->query('range', 'all');
            $baseQuery = VibrationTelemetry::query();
            if ($filterByNode) {
                $baseQuery->where('node_code', $selectedNode);
            }

            $query = (clone $baseQuery)->orderBy('id', 'desc');
            if ($range === 'today') {
                $query->whereDate('recorded_at', Carbon::today());
            } elseif ($range === '7d' || $range === 'week') {
                $query->where('recorded_at', '>=', Carbon::now()->subDays(7));
            } elseif ($range === '30d') {
                $query->where('recorded_at', '>=', Carbon::now()->subDays(30));
            }

            $telemetries = $query->take(100)->get();
            $totalCount = (clone $baseQuery)->count();
            $normalCount = (clone $baseQuery)->where('condition', 'NORMAL')->count();
            $scoringCount = (clone $baseQuery)->where('condition', 'SCORING')->count();
            $damagedCount = (clone $baseQuery)->where('condition', 'DAMAGED')->count();

            // Kalkulasi Tren 24 Jam Terakhir (WIB)
            $hourlyBuckets = [];
            for ($i = 23; $i >= 0; $i--) {
                $hourPoint = Carbon::now('Asia/Jakarta')->subHours($i);
                $hourlyBuckets[] = [
                    'label'   => $hourPoint->format('H:00'),
                    'utc_key' => $hourPoint->copy()->setTimezone('UTC')->format('Y-m-d H:00'),
                ];
            }

            $rawHourly = (clone $baseQuery)->where('recorded_at', '>=', Carbon::now()->subHours(24))
                ->selectRaw('DATE_FORMAT(recorded_at, "%Y-%m-%d %H:00") as utc_hour, AVG(p2p_z) as avg_p2p')
                ->groupBy('utc_hour')
                ->get()
                ->keyBy('utc_hour');

            $chart24hLabels = [];
            $chart24hP2p = [];
            foreach ($hourlyBuckets as $b) {
                $chart24hLabels[] = $b['label'];
                $val = isset($rawHourly[$b['utc_key']]) ? round((float)$rawHourly[$b['utc_key']]->avg_p2p, 4) : 0.0;
                $chart24hP2p[] = $val;
            }

            // Statistik Peak-to-Peak Z (P2P_z) 24 Jam
            $maxTelemetry24h = (clone $baseQuery)->where('recorded_at', '>=', Carbon::now()->subHours(24))
                ->orderBy('p2p_z', 'desc')
                ->first();
            $peakP2pVal = $maxTelemetry24h ? round((float)$maxTelemetry24h->p2p_z, 4) : 0.0;
            $peakP2pTime = $maxTelemetry24h && $maxTelemetry24h->recorded_at ? $maxTelemetry24h->recorded_at->copy()->setTimezone('Asia/Jakarta')->format('H:i') . ' WIB' : '-';
            $avgP2p24h = round((float)((clone $baseQuery)->where('recorded_at', '>=', Carbon::now()->subHours(24))->avg('p2p_z') ?? 0), 4);

            // 25 Sampel Real-time Terakhir (WIB)
            $recent25 = $telemetries->take(25)->reverse()->values();
            $chartRtLabels = $recent25->map(fn($r) => $r->recorded_at ? $r->recorded_at->copy()->setTimezone('Asia/Jakarta')->format('H:i:s') : '00:00:00')->toArray();
            $chartRtP2p = $recent25->map(fn($r) => round((float)$r->p2p_z, 4))->toArray();
        } catch (\Throwable $e) {
            $telemetries = collect([]);
            $totalCount = 0; $normalCount = 0; $scoringCount = 0; $damagedCount = 0;
            $chart24hLabels = []; $chart24hP2p = [];
            $chartRtLabels = []; $chartRtP2p = [];
            $peakP2pVal = 0; $peakP2pTime = '-'; $avgP2p24h = 0;
        }

        $isOnline = $this->resolveNodeOnlineState($selectedNode);
        $timerMeta = $this->resolveAllSensorTimers($filterByNode ? $selectedNode : null, $filterByNode ? $isOnline : null);
        $sensorTimers = $timerMeta['timers'];

        return view('riwayat-pengukuran', compact(
            'telemetries', 'totalCount', 'normalCount', 'scoringCount', 'damagedCount',
            'chart24hLabels', 'chart24hP2p', 'chartRtLabels', 'chartRtP2p',
            'peakP2pVal', 'peakP2pTime', 'avgP2p24h', 'isOnline',
            'deviceNodes', 'selectedNode', 'sensorTimers'
        ));
    }

    /**
     * Endpoint Data Real-time Polling untuk Riwayat Pengukuran (GET /riwayat-pengukuran/live-data)
     */
    public function liveHistoryData(Request $request)
    {
        try {
            $lastId = (int)$request->query('last_id', 0);
            $selectedNode = trim((string) $request->query('node_code', 'ALL'));
            $filterByNode = ($selectedNode !== '' && strtoupper($selectedNode) !== 'ALL');

            $baseQuery = VibrationTelemetry::query();
            if ($filterByNode) {
                $baseQuery->where('node_code', $selectedNode);
            }

            // Ambil rekaman baru yang masuk setelah last_id
            $newRowsQuery = (clone $baseQuery);
            if ($lastId > 0) {
                $newRowsQuery->where('id', '>', $lastId);
            }
            $newRows = $newRowsQuery->orderBy('id', 'asc')->take(50)->get();

            $formattedRows = $newRows->map(function($t) {
                $timeWib = $t->recorded_at ? $t->recorded_at->copy()->setTimezone('Asia/Jakarta') : null;
                $cond = $t->condition;
                $condText = ($cond === 'DAMAGED') ? 'RUSAK' : (($cond === 'SCORING') ? 'TERKIKIS' : 'NORMAL');
                $condBg = ($cond === 'DAMAGED') ? '#fee2e2' : (($cond === 'SCORING') ? '#fef3c7' : '#ccfbf1');
                $condColor = ($cond === 'DAMAGED') ? '#dc2626' : (($cond === 'SCORING') ? '#d97706' : '#0d8a7c');
                $condBorder = ($cond === 'DAMAGED') ? '#ef4444' : (($cond === 'SCORING') ? '#f59e0b' : '#14b8a6');
                $sessionId = '#GS-' . ($timeWib ? $timeWib->format('Ymd-Hi') : '20261031-1420') . '-' . str_pad($t->id, 3, '0', STR_PAD_LEFT);
                $timeFormatted = $timeWib ? $timeWib->translatedFormat('d M Y, H:i:s') : '-';

                $wz = (float)$t->wamp_z;
                $wy = (float)$t->wamp_y;
                return [
                    'id'               => $t->id,
                    'node_code'        => $t->node_code,
                    'session_id'       => $sessionId,
                    'time_formatted'   => $timeFormatted,
                    'time_clock'       => $timeWib ? $timeWib->format('H:i:s') : '00:00:00',
                    'p2p_z'            => number_format((float)$t->p2p_z, 4),
                    'p2p_z_num'        => round((float)$t->p2p_z, 4),
                    'wamp_z'           => (fmod($wz, 1.0) === 0.0) ? (string)(int)$wz : number_format($wz, 2),
                    'wamp_y'           => (fmod($wy, 1.0) === 0.0) ? (string)(int)$wy : number_format($wy, 2),
                    'condition'        => $cond,
                    'condition_text'   => $condText,
                    'cond_bg'          => $condBg,
                    'cond_color'       => $condColor,
                    'cond_border'      => $condBorder,
                    'confidence_score' => number_format((float)$t->confidence_score, 1),
                ];
            });

            $totalCount = (clone $baseQuery)->count();
            $normalCount = (clone $baseQuery)->where('condition', 'NORMAL')->count();
            $scoringCount = (clone $baseQuery)->where('condition', 'SCORING')->count();
            $damagedCount = (clone $baseQuery)->where('condition', 'DAMAGED')->count();
            $latestId = (clone $baseQuery)->max('id') ?? $lastId;

            $isOnline = $this->resolveNodeOnlineState($selectedNode);
            $timerMeta = $this->resolveAllSensorTimers($filterByNode ? $selectedNode : null, $filterByNode ? $isOnline : null);

            return response()->json([
                'success'       => true,
                'node_code'     => $filterByNode ? $selectedNode : 'ALL',
                'is_online'     => $isOnline,
                'status'        => $isOnline ? 'ONLINE' : 'OFFLINE',
                'has_new'       => count($formattedRows) > 0,
                'latest_id'     => $latestId,
                'total_count'   => $totalCount,
                'normal_count'  => $normalCount,
                'scoring_count' => $scoringCount,
                'damaged_count' => $damagedCount,
                'new_records'   => $formattedRows,
                'sensor_timers' => $timerMeta['timers'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ekspor Data Riwayat Telemetri ke CSV (GET /riwayat-pengukuran/export-csv)
     */
    public function exportCsv(Request $request)
    {
        $range = $request->query('range', 'all');
        $condition = strtolower($request->query('condition', 'all'));
        $nodeCode = trim((string) $request->query('node_code', 'ALL'));
        $filterByNode = ($nodeCode !== '' && strtoupper($nodeCode) !== 'ALL');

        $query = VibrationTelemetry::orderBy('id', 'desc');
        if ($filterByNode) {
            $query->where('node_code', $nodeCode);
        }

        if ($range === 'today') {
            $query->whereDate('recorded_at', Carbon::today());
        } elseif ($range === 'week' || $range === '7d') {
            $query->where('recorded_at', '>=', Carbon::now()->subDays(7));
        } elseif ($range === 'month' || $range === '30d') {
            $query->where('recorded_at', '>=', Carbon::now()->subDays(30));
        }

        if ($condition === 'normal') {
            $query->where('condition', 'NORMAL');
        } elseif ($condition === 'scoring' || $condition === 'terkikis') {
            $query->where('condition', 'SCORING');
        } elseif ($condition === 'damaged' || $condition === 'rusak') {
            $query->where('condition', 'DAMAGED');
        }

        $records = $query->take(20000)->get();
        $nodeSuffix = $filterByNode ? '_' . strtolower($nodeCode) : '';
        $condSuffix = ($condition !== 'all') ? '_' . $condition : '';
        $fileName = 'gearsense_telemetri_' . $range . $nodeSuffix . $condSuffix . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'ID', 'Node Code', 'Timestamp (WIB)', 'Condition', 'WA_z', 'P2P_z (g)',
            'WA_y', 'FIS Score (z_hat)', 'Confidence (%)', 'Sampling Rate (Hz)'
        ];

        $callback = function() use ($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $row) {
                $timeWib = $row->recorded_at ? $row->recorded_at->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') : '-';
                fputcsv($file, [
                    $row->id,
                    $row->node_code,
                    $timeWib,
                    $row->condition,
                    $row->wamp_z,
                    $row->p2p_z,
                    $row->wamp_y,
                    $row->fis_score,
                    $row->confidence_score,
                    $row->sampling_rate_hz,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper: susun query filter hapus/hitung data berdasarkan rentang tanggal, kondisi, dan node_code.
     */
    protected function buildDeleteRangeQuery(bool $deleteAll, ?string $startDate, ?string $endDate, string $condition, string $nodeCode)
    {
        if ($deleteAll) {
            $query = VibrationTelemetry::query();
        } else {
            $start = Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay();
            $end = Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay();
            $query = VibrationTelemetry::whereBetween('recorded_at', [$start, $end]);
        }

        if ($nodeCode !== '' && strtoupper($nodeCode) !== 'ALL') {
            $query->where('node_code', $nodeCode);
        }

        if ($condition === 'normal') {
            $query->where('condition', 'NORMAL');
        } elseif ($condition === 'scoring' || $condition === 'terkikis') {
            $query->where('condition', 'SCORING');
        } elseif ($condition === 'damaged' || $condition === 'rusak') {
            $query->where('condition', 'DAMAGED');
        }

        return $query;
    }

    /**
     * Hitung perkiraan data telemetri yang cocok sebelum dihapus
     * (POST /riwayat-pengukuran/check-delete-count)
     */
    public function checkDeleteDataRange(Request $request)
    {
        try {
            $deleteAll = filter_var($request->input('delete_all', false), FILTER_VALIDATE_BOOLEAN);
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $condition = strtolower($request->input('condition', 'all'));
            $nodeCode = trim((string) $request->input('node_code', 'ALL'));

            if (!$deleteAll && (!$startDate || !$endDate)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tanggal mulai dan selesai harus diisi.',
                ], 422);
            }

            $query = $this->buildDeleteRangeQuery($deleteAll, $startDate, $endDate, $condition, $nodeCode);
            $count = $query->count();

            return response()->json([
                'success' => true,
                'count'   => $count,
                'start'   => $deleteAll ? 'Semua' : Carbon::parse($startDate, 'Asia/Jakarta')->format('d M Y'),
                'end'     => $deleteAll ? 'Semua' : Carbon::parse($endDate, 'Asia/Jakarta')->format('d M Y'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus data telemetri berdasarkan rentang waktu kalender & jenis data
     * (POST /riwayat-pengukuran/delete-data)
     */
    public function deleteDataRange(Request $request)
    {
        try {
            $deleteAll = filter_var($request->input('delete_all', false), FILTER_VALIDATE_BOOLEAN);
            $validated = $request->validate([
                'start_date' => $deleteAll ? 'nullable|date' : 'required|date',
                'end_date'   => $deleteAll ? 'nullable|date' : 'required|date|after_or_equal:start_date',
                'condition'  => 'nullable|string',
                'node_code'  => 'nullable|string|max:50',
            ]);

            $startDate = $validated['start_date'] ?? null;
            $endDate = $validated['end_date'] ?? null;
            $condition = strtolower($validated['condition'] ?? 'all');
            $nodeCode = trim((string) ($validated['node_code'] ?? 'ALL'));
            $filterByNode = ($nodeCode !== '' && strtoupper($nodeCode) !== 'ALL');

            $query = $this->buildDeleteRangeQuery($deleteAll, $startDate, $endDate, $condition, $nodeCode);
            $deletedCount = $query->delete();

            // Bersihkan cache telemetri terbaru jika semua data dihapus agar UI langsung sinkron
            if ($deleteAll || $condition === 'all') {
                Cache::forget('latest_gearsense_telemetry');
                if ($filterByNode) {
                    Cache::forget('latest_gearsense_telemetry_' . $nodeCode);
                } else {
                    foreach (DeviceNode::pluck('node_code') as $nc) {
                        Cache::forget('latest_gearsense_telemetry_' . $nc);
                    }
                }
            }

            // Catat ke Log Audit Keamanan
            try {
                $operator = session('gearsense_user', 'Administrator');
                $scopeDesc = $deleteAll ? 'SEMUA RENTANG WAKTU' : "rentang {$startDate} s/d {$endDate}";
                $nodeDesc = $filterByNode ? $nodeCode : 'SEMUA NODE';
                SecurityAuditLog::create([
                    'user_id'     => session('gearsense_user_id'),
                    'username'    => session('gearsense_username', $operator),
                    'event_type'  => 'TELEMETRY_DATA_PURGE',
                    'severity'    => 'WARNING',
                    'description' => "Menghapus {$deletedCount} data telemetri ({$nodeDesc}) {$scopeDesc} (Kondisi: " . strtoupper($condition) . ")",
                    'ip_address'  => $request->ip(),
                    'user_agent'  => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {}

            return response()->json([
                'success'       => true,
                'message'       => "Berhasil menghapus " . number_format($deletedCount) . " rekaman data telemetri dari database.",
                'deleted_count' => $deletedCount,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper deteksi anomali insiden & notifikasi telegram otomatis
     */
    protected function handleIncidentDetection($nodeCode, $condition, $telemetry)
    {
        try {
            $severity = ($condition === 'DAMAGED') ? 'CRITICAL' : 'WARNING';
            $recommendation = ($condition === 'DAMAGED')
                ? 'Peringatan kerusakan parah roda gigi! Hentikan konveyor segera dan lakukan penggantian modul gigi.'
                : 'Peringatan keausan / erosi permukaan roda gigi terdeteksi. Lakukan pembersihan debris dan pelumasan ulang NLGI #2.';

            $code = 'INC-' . date('Y') . '-' . str_pad(IncidentLog::count() + 1, 3, '0', STR_PAD_LEFT);

            $incident = IncidentLog::create([
                'incident_code'        => $code,
                'node_code'            => $nodeCode,
                'severity'             => $severity,
                'condition_detected'   => $condition,
                'peak_acceleration_g'  => $telemetry->p2p_z,
                'dominant_frequency_hz'=> 48.5,
                'prescriptive_action'  => $recommendation,
                'started_at'           => Carbon::now(),
                'status'               => 'OPEN',
                'telegram_notified'    => false,
            ]);

            // Kirim notifikasi Telegram jika Bot Token & Chat ID terkonfigurasi (Non-Blocking Guard)
            $telegramConfig = TelegramConfig::first();
            if ($telegramConfig && !empty($telegramConfig->bot_token) && !empty($telegramConfig->status_monitoring)) {
                $shouldNotify = ($condition === 'DAMAGED' && (bool)$telegramConfig->notify_on_damaged)
                             || ($condition === 'SCORING' && (bool)$telegramConfig->notify_on_scoring);

                $token = trim($telegramConfig->bot_token);
                // Lewati jika token dummy/seeder agar tidak menyebabkan server PHP blocking
                $isDummyToken = (strpos($token, '123456:ABC') !== false || strlen($token) < 25);

                if ($shouldNotify && !$isDummyToken) {
                    $recipients = TelegramRecipient::where('is_active', true)->get();
                    $classHeader = ($condition === 'DAMAGED')
                        ? "🚨 *KLASIFIKASI: DAMAGED*"
                        : "⚠️ *KLASIFIKASI: SCORING*";
                    $message = "{$classHeader}\n\n"
                             . "• *Node:* `{$nodeCode}` | *Insiden:* `{$incident->incident_code}`\n"
                             . "• *WA_z:* `{$telemetry->wamp_z}`\n"
                             . "• *P2P_z:* `{$telemetry->p2p_z} g`\n"
                             . "• *WA_y:* `{$telemetry->wamp_y}`\n"
                             . "• *FIS Score:* `{$telemetry->fis_score}`\n"
                             . "• *Tindakan:* {$recommendation}\n"
                             . "• *Waktu:* " . Carbon::now('Asia/Jakarta')->format('d/m/Y H:i:s') . " WIB";

                    $sentAny = false;
                    foreach ($recipients as $rec) {
                        try {
                            $res = Http::timeout(1)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                                'chat_id'    => $rec->chat_id,
                                'text'       => $message,
                                'parse_mode' => 'Markdown',
                            ]);
                            if ($res->successful()) {
                                $sentAny = true;
                            } else {
                                break; // Jika gagal, jangan loop recipient lain agar tidak lag
                            }
                        } catch (\Throwable $err) {
                            break; // Timeout/koneksi putus: hentikan loop seketika
                        }
                    }

                    if ($sentAny) {
                        $incident->update(['telegram_notified' => true]);
                    }
                }
            }
        } catch (\Throwable $e) {}
    }
}
