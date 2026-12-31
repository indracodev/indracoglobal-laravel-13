<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use App\Support\CsvHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 25;

    private const int PRUNE_RETENTION_DAYS = 90;

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $logs = $this->buildQuery($filters)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $prunableCutoff = now()->subDays(self::PRUNE_RETENTION_DAYS);
        $todayStart = now()->startOfDay();
        $failedCutoff = now()->subDays(7);

        $agg = AdminActivityLog::query()
            ->selectRaw(
                'COUNT(*) as total_count, '
                .'SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today_count, '
                .'SUM(CASE WHEN action = ? AND created_at >= ? THEN 1 ELSE 0 END) as failed_7d_count, '
                .'SUM(CASE WHEN created_at < ? THEN 1 ELSE 0 END) as prunable_count',
                [$todayStart, 'login_failed', $failedCutoff, $prunableCutoff],
            )
            ->first();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
            'actionLabels' => AdminActivityLog::ACTION_LABELS,
            'filters' => $filters,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
            'stats' => [
                'total' => (int) ($agg?->total_count ?? 0),
                'today' => (int) ($agg?->today_count ?? 0),
                'failed_logins_7d' => (int) ($agg?->failed_7d_count ?? 0),
                'prunable' => (int) ($agg?->prunable_count ?? 0),
            ],
            'retentionDays' => self::PRUNE_RETENTION_DAYS,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $filename = 'indraco-activity-logs-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($filters): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, CsvHelper::UTF8_BOM);
            CsvHelper::writeRow($handle, [
                'Waktu',
                'Pengguna',
                'Surel',
                'Peran',
                'Aksi',
                'Modul',
                'Keterangan',
                'Metode',
                'Path',
                'IP',
            ]);

            foreach (
                $this->buildQuery($filters)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->cursor() as $log
            ) {
                CsvHelper::writeRow($handle, [
                    $log->created_at?->format('Y-m-d H:i:s') ?? '',
                    (string) $log->user_name,
                    (string) ($log->user_email ?? ''),
                    $log->roleLabel(),
                    $log->actionLabel(),
                    (string) $log->module,
                    (string) $log->description,
                    (string) $log->method,
                    (string) $log->path,
                    (string) ($log->ip_address ?? ''),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function prune(): RedirectResponse
    {
        $cutoff = now()->subDays(self::PRUNE_RETENTION_DAYS);
        $deleted = AdminActivityLog::query()
            ->where('created_at', '<', $cutoff)
            ->delete();

        $message = $deleted > 0
            ? number_format($deleted).' catatan log aktivitas lebih dari '.self::PRUNE_RETENTION_DAYS.' hari berhasil dibersihkan.'
            : 'Tidak ada log aktivitas yang lebih lama dari '.self::PRUNE_RETENTION_DAYS.' hari.';

        return redirect()
            ->route('admin.activity-logs.index')
            ->with('success', $message);
    }

    /**
     * @return array{q: string, user_id: ?int, role: string, action: string}
     */
    private function extractFilters(Request $request): array
    {
        $q = trim($request->string('q')->toString());
        $userId = $request->integer('user_id');
        $role = $request->string('role')->toString();
        $action = $request->string('action')->toString();

        return [
            'q' => $q,
            'user_id' => $userId > 0 ? $userId : null,
            'role' => in_array($role, User::ROLES, true) ? $role : '',
            'action' => array_key_exists($action, AdminActivityLog::ACTION_LABELS) ? $action : '',
        ];
    }

    /**
     * @param  array{q: string, user_id: ?int, role: string, action: string}  $filters
     * @return Builder<AdminActivityLog>
     */
    private function buildQuery(array $filters): Builder
    {
        $query = AdminActivityLog::query();

        if ($filters['user_id'] !== null) {
            $query->where('user_id', $filters['user_id']);
        }

        if ($filters['role'] !== '') {
            $query->where('user_role', $filters['role']);
        }

        if ($filters['action'] !== '') {
            $query->where('action', $filters['action']);
        }

        if ($filters['q'] !== '') {
            $escaped = addcslashes(mb_strtolower($filters['q'], 'UTF-8'), '%_\\');
            $pattern = '%'.$escaped.'%';
            $query->where(static function (Builder $sub) use ($pattern): void {
                $sub->whereRaw('LOWER(user_name) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(user_email, \'\')) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(module) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(ip_address, \'\')) LIKE ?', [$pattern]);
            });
        }

        return $query;
    }
}
