<?php

namespace App\Http\Controllers;

use App\Models\IncidentLog;
use App\Models\SecurityAuditLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    /**
     * Susun query daftar insiden untuk Dashboard dengan prioritas insiden belum selesai (OPEN/INVESTIGATING) di atas.
     *
     * @param string|null $nodeCode
     * @param string|null $statusFilter
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function buildDashboardIncidentsQuery(?string $nodeCode = null, ?string $statusFilter = null)
    {
        $query = IncidentLog::query();

        $normalizedNode = trim((string) $nodeCode);
        if ($normalizedNode !== '' && strtoupper($normalizedNode) !== 'ALL') {
            $query->where('node_code', $normalizedNode);
        }

        $normalizedStatus = strtoupper(trim((string) $statusFilter));
        if ($normalizedStatus === 'OPEN') {
            $query->where('status', '!=', 'RESOLVED');
        } elseif ($normalizedStatus === 'RESOLVED') {
            $query->where('status', 'RESOLVED');
        }

        return $query
            ->orderByRaw("CASE WHEN status = 'RESOLVED' THEN 1 ELSE 0 END ASC")
            ->orderBy('id', 'desc');
    }

    /**
     * Hitung jumlah insiden berstatus aktif (OPEN/INVESTIGATING) dan RESOLVED sesuai filter node opsional.
     *
     * @param string|null $nodeCode
     * @return array{open_count: int, resolved_count: int}
     */
    public static function getIncidentCounts(?string $nodeCode = null): array
    {
        $baseQuery = IncidentLog::query();
        $normalizedNode = trim((string) $nodeCode);
        if ($normalizedNode !== '' && strtoupper($normalizedNode) !== 'ALL') {
            $baseQuery->where('node_code', $normalizedNode);
        }

        $openCount = (clone $baseQuery)->where('status', '!=', 'RESOLVED')->count();
        $resolvedCount = (clone $baseQuery)->where('status', 'RESOLVED')->count();

        return [
            'open_count'     => $openCount,
            'resolved_count' => $resolvedCount,
        ];
    }

    /**
     * Format satu objek IncidentLog menjadi payload JSON aman untuk Dashboard.
     *
     * @param IncidentLog $inc
     * @return array<string, mixed>
     */
    public static function formatIncidentPayload(IncidentLog $inc): array
    {
        $startedAt = $inc->started_at ?? $inc->created_at;
        $resolvedAt = $inc->resolved_at;
        $status = strtoupper((string) ($inc->status ?? 'OPEN'));

        return [
            'id'                    => (int) $inc->id,
            'incident_code'         => (string) ($inc->incident_code ?? ''),
            'node_code'             => (string) ($inc->node_code ?? 'ESP32-GEARSENSE-01'),
            'severity'              => strtoupper((string) ($inc->severity ?? 'WARNING')),
            'condition_detected'    => strtoupper((string) ($inc->condition_detected ?? 'SCORING')),
            'peak_acceleration_g'   => (float) ($inc->peak_acceleration_g ?? 0),
            'dominant_frequency_hz' => $inc->dominant_frequency_hz !== null ? (float) $inc->dominant_frequency_hz : null,
            'prescriptive_action'   => (string) ($inc->prescriptive_action ?? ''),
            'status'                => $status,
            'is_resolved'           => ($status === 'RESOLVED'),
            'started_at_wib'        => $startedAt ? $startedAt->copy()->timezone('Asia/Jakarta')->format('d/m H:i:s') : Carbon::now('Asia/Jakarta')->format('d/m H:i:s'),
            'resolved_at_wib'       => $resolvedAt ? $resolvedAt->copy()->timezone('Asia/Jakarta')->format('d/m H:i:s') : null,
            'duration_seconds'      => $inc->duration_seconds !== null ? (int) $inc->duration_seconds : null,
            'resolved_by'           => $inc->resolved_by ? (string) $inc->resolved_by : null,
        ];
    }

    /**
     * Ambil daftar insiden terkini beserta ringkasan status (GET /incidents).
     */
    public function index(Request $request)
    {
        try {
            $nodeCode = trim((string) $request->query('node_code', 'ALL'));
            $status = strtoupper(trim((string) $request->query('status', 'ALL')));
            $limit = (int) $request->query('limit', 15);
            $limit = max(1, min(50, $limit));

            $incidents = self::buildDashboardIncidentsQuery($nodeCode, $status)
                ->take($limit)
                ->get()
                ->map(function (IncidentLog $inc) {
                    return self::formatIncidentPayload($inc);
                })
                ->values();

            $counts = self::getIncidentCounts($nodeCode);

            return response()->json([
                'success'        => true,
                'incidents'      => $incidents,
                'open_count'     => $counts['open_count'],
                'resolved_count' => $counts['resolved_count'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success'        => false,
                'message'        => 'Gagal memuat daftar insiden: ' . $e->getMessage(),
                'incidents'      => [],
                'open_count'     => 0,
                'resolved_count' => 0,
            ], 500);
        }
    }

    /**
     * Tandai insiden sebagai RESOLVED setelah dicek/ditangani teknisi (POST /incidents/{id}/resolve).
     */
    public function resolve(Request $request, $id)
    {
        try {
            $incident = IncidentLog::find($id);
            if (!$incident) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data insiden tidak ditemukan.',
                ], 404);
            }

            $nodeCodeFilter = trim((string) $request->input('node_code', 'ALL'));

            if (strtoupper((string) $incident->status) === 'RESOLVED') {
                $counts = self::getIncidentCounts($nodeCodeFilter);

                return response()->json([
                    'success'          => true,
                    'already_resolved' => true,
                    'message'          => "Insiden {$incident->incident_code} sudah berstatus RESOLVED.",
                    'incident'         => self::formatIncidentPayload($incident),
                    'open_count'       => $counts['open_count'],
                    'resolved_count'   => $counts['resolved_count'],
                ]);
            }

            $resolvedAt = Carbon::now();
            $startedAt = $incident->started_at ?? $incident->created_at ?? $resolvedAt;
            $durationSeconds = max(0, $resolvedAt->diffInSeconds($startedAt));
            $resolverName = trim((string) (session('gearsense_user') ?: session('gearsense_username') ?: 'Teknisi'));
            $resolverUsername = trim((string) (session('gearsense_username') ?: $resolverName));

            $incident->update([
                'status'           => 'RESOLVED',
                'resolved_at'      => $resolvedAt,
                'duration_seconds' => $durationSeconds,
                'resolved_by'      => $resolverName,
            ]);

            try {
                SecurityAuditLog::create([
                    'user_id'     => session('gearsense_user_id'),
                    'username'    => $resolverUsername,
                    'event_type'  => 'INCIDENT_RESOLVED',
                    'severity'    => 'INFO',
                    'description' => "Insiden {$incident->incident_code} ({$incident->node_code}, {$incident->condition_detected}) ditandai RESOLVED oleh {$resolverName}.",
                    'ip_address'  => $request->ip(),
                    'user_agent'  => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {
            }

            $counts = self::getIncidentCounts($nodeCodeFilter);

            return response()->json([
                'success'          => true,
                'already_resolved' => false,
                'message'          => "Insiden {$incident->incident_code} berhasil ditandai RESOLVED.",
                'incident'         => self::formatIncidentPayload($incident->fresh() ?? $incident),
                'open_count'       => $counts['open_count'],
                'resolved_count'   => $counts['resolved_count'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status insiden: ' . $e->getMessage(),
            ], 500);
        }
    }
}
