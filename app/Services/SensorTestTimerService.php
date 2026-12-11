<?php

namespace App\Services;

use Carbon\Carbon;

class SensorTestTimerService
{
    protected string $storagePath;

    public function __construct(?string $storagePath = null)
    {
        $this->storagePath = $storagePath ?: storage_path('app/sensor_test_sessions.json');
    }

    protected function defaultState(string $nodeCode): array
    {
        return [
            'node_code'           => $nodeCode,
            'accumulated_seconds' => 0.0,
            'started_at'          => null,
            'last_active_at'      => null,
            'is_running'          => false,
            'updated_at'          => Carbon::now('Asia/Jakarta')->toIso8601String(),
        ];
    }

    protected function normalizeNodeCode(string $nodeCode): string
    {
        $clean = strtoupper(trim($nodeCode));
        return $clean !== '' ? $clean : 'ESP32-GEARSENSE-01';
    }

    protected function withLock(callable $callback)
    {
        $dir = dirname($this->storagePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $fp = @fopen($this->storagePath, 'c+');
        if (!$fp) {
            $data = [];
            $result = $callback($data);
            return $result;
        }

        try {
            flock($fp, LOCK_EX);
            $raw = stream_get_contents($fp);
            $data = $raw ? json_decode($raw, true) : [];
            if (!is_array($data)) {
                $data = [];
            }

            $dirty = false;
            $result = $callback($data, $dirty);

            if ($dirty) {
                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                fflush($fp);
            }

            return $result;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    protected function computeElapsed(array $state, float $now): int
    {
        $acc = (float) ($state['accumulated_seconds'] ?? 0.0);
        if (!empty($state['is_running']) && !empty($state['started_at'])) {
            $acc += max(0.0, $now - (float) $state['started_at']);
        }
        return max(0, (int) floor($acc));
    }

    public static function formatDuration(int $totalSeconds): string
    {
        $totalSeconds = max(0, $totalSeconds);
        $h = intdiv($totalSeconds, 3600);
        $m = intdiv($totalSeconds % 3600, 60);
        $s = $totalSeconds % 60;
        return sprintf('%02dj : %02dm : %02dd', $h, $m, $s);
    }

    protected function toPublicState(array $state, float $now): array
    {
        $elapsed = $this->computeElapsed($state, $now);
        $isRunning = !empty($state['is_running']);

        $statusLabel = 'STANDBY';
        if ($isRunning) {
            $statusLabel = 'BERJALAN';
        } elseif ($elapsed > 0) {
            $statusLabel = 'TERHENTI';
        }

        return [
            'node_code'       => $state['node_code'],
            'elapsed_seconds' => $elapsed,
            'formatted'       => self::formatDuration($elapsed),
            'is_running'      => $isRunning,
            'status_label'    => $statusLabel,
            'updated_at'      => $state['updated_at'] ?? null,
        ];
    }

    /**
     * Dipanggil saat paket telemetri masuk dari ESP32 (POST /api/telemetry).
     * Otomatis mulai/melanjutkan timer, dan menutup jeda offline bila ada selang > 3 detik.
     */
    public function recordTelemetryPing(string $nodeCode, ?float $now = null): array
    {
        $code = $this->normalizeNodeCode($nodeCode);
        $now = $now ?? microtime(true);

        return $this->withLock(function (&$data, &$dirty) use ($code, $now) {
            $state = $data[$code] ?? $this->defaultState($code);
            $prevLastActive = !empty($state['last_active_at']) ? (float) $state['last_active_at'] : null;

            if (!empty($state['is_running']) && !empty($state['started_at'])) {
                if ($prevLastActive !== null && ($now - $prevLastActive) > 3.0) {
                    $startedAt = (float) $state['started_at'];
                    $stopAt = min($now, max($startedAt, $prevLastActive + 2.5));
                    $state['accumulated_seconds'] = (float) ($state['accumulated_seconds'] ?? 0.0) + max(0.0, $stopAt - $startedAt);
                    $state['started_at'] = $now;
                }
            } else {
                $state['is_running'] = true;
                $state['started_at'] = $now;
            }

            $state['last_active_at'] = $now;
            $state['updated_at'] = Carbon::now('Asia/Jakarta')->toIso8601String();
            $data[$code] = $state;
            $dirty = true;

            return $this->toPublicState($state, $now);
        });
    }

    /**
     * Sinkronisasi state tunggal terhadap status ONLINE/OFFLINE terkini (100% otomatis).
     *
     * @return array{0: array, 1: bool}
     */
    protected function syncStateWithOnline(array $state, ?bool $isOnline, float $now): array
    {
        if ($isOnline === null) {
            return [$state, false];
        }

        if ($isOnline) {
            if (empty($state['is_running'])) {
                $state['is_running'] = true;
                $state['started_at'] = $now;
                $state['last_active_at'] = $now;
                $state['updated_at'] = Carbon::now('Asia/Jakarta')->toIso8601String();
                return [$state, true];
            }

            $lastActive = !empty($state['last_active_at']) ? (float) $state['last_active_at'] : null;
            if ($lastActive !== null && ($now - $lastActive) > 3.0 && !empty($state['started_at'])) {
                $startedAt = (float) $state['started_at'];
                $stopAt = min($now, max($startedAt, $lastActive + 2.5));
                $state['accumulated_seconds'] = (float) ($state['accumulated_seconds'] ?? 0.0) + max(0.0, $stopAt - $startedAt);
                $state['started_at'] = $now;
                $state['last_active_at'] = $now;
                $state['updated_at'] = Carbon::now('Asia/Jakarta')->toIso8601String();
                return [$state, true];
            }

            return [$state, false];
        }

        if (!empty($state['is_running'])) {
            $startedAt = (float) ($state['started_at'] ?? $now);
            $lastActive = !empty($state['last_active_at']) ? (float) $state['last_active_at'] : $now;
            $stopAt = min($now, max($startedAt, $lastActive + 2.5));
            $state['accumulated_seconds'] = (float) ($state['accumulated_seconds'] ?? 0.0) + max(0.0, $stopAt - $startedAt);
            $state['is_running'] = false;
            $state['started_at'] = null;
            $state['updated_at'] = Carbon::now('Asia/Jakarta')->toIso8601String();
            return [$state, true];
        }

        return [$state, false];
    }

    /**
     * Sinkronisasi state timer berdasarkan status ONLINE/OFFLINE terkini, lalu kembalikan state publik.
     */
    public function getState(string $nodeCode, ?bool $isOnline = null, ?float $now = null): array
    {
        $code = $this->normalizeNodeCode($nodeCode);
        $states = $this->getStatesForNodes([$code => $isOnline], $now);
        return $states[$code];
    }

    /**
     * Ambil state untuk daftar node sekaligus.
     *
     * @param array<string, bool|null> $nodeOnlineMap [node_code => isOnline|null]
     */
    public function getStatesForNodes(array $nodeOnlineMap, ?float $now = null): array
    {
        $now = $now ?? microtime(true);

        return $this->withLock(function (&$data, &$dirty) use ($nodeOnlineMap, $now) {
            $results = [];
            foreach ($nodeOnlineMap as $rawCode => $isOnline) {
                $code = $this->normalizeNodeCode((string) $rawCode);
                $state = $data[$code] ?? $this->defaultState($code);
                [$synced, $changed] = $this->syncStateWithOnline($state, $isOnline, $now);

                if ($changed) {
                    $data[$code] = $synced;
                    $dirty = true;
                }

                $results[$code] = $this->toPublicState($synced, $now);
            }
            return $results;
        });
    }

    public function reset(string $nodeCode, bool $isOnline = false, ?float $now = null): array
    {
        $code = $this->normalizeNodeCode($nodeCode);
        $now = $now ?? microtime(true);

        return $this->withLock(function (&$data, &$dirty) use ($code, $isOnline, $now) {
            $state = $this->defaultState($code);
            if ($isOnline) {
                $state['is_running'] = true;
                $state['started_at'] = $now;
                $state['last_active_at'] = $now;
            }
            $state['updated_at'] = Carbon::now('Asia/Jakarta')->toIso8601String();
            $data[$code] = $state;
            $dirty = true;

            return $this->toPublicState($state, $now);
        });
    }
}
