<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use App\Models\VerificationEvent;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class ArchiveStats
{
    public function snapshot(?CarbonInterface $month = null): array
    {
        $activityMonth = ($month ?? now())->copy()->startOfMonth();
        $total = Document::query()->count();
        $withQr = Document::query()->whereNotNull('token')->count();
        $storageBytes = (int) Document::query()->sum('size_bytes');
        $integrityOk = Document::query()->where('integrity_ok', true)->count();
        $integrityFail = Document::query()->where('integrity_ok', false)->count();
        $integrityUnchecked = Document::query()->whereNull('integrity_ok')->count();
        $found = VerificationEvent::query()->where('outcome', 'found')->count();
        $notFound = VerificationEvent::query()->where('outcome', 'not_found')->count();
        $verifications = VerificationEvent::query()->count();
        $checked = $integrityOk + $integrityFail;

        return [
            'total' => $total,
            'with_qr' => $withQr,
            'without_qr' => $total - $withQr,
            'qr_percent' => $this->percent($withQr, $total),
            'without_qr_percent' => $this->percent($total - $withQr, $total),
            'storage_bytes' => $storageBytes,
            'storage_label' => $this->formatBytes($storageBytes),
            'verifications' => $verifications,
            'found' => $found,
            'not_found' => $notFound,
            'found_percent' => $this->percent($found, $verifications),
            'not_found_percent' => $this->percent($notFound, $verifications),
            'integrity_ok' => $integrityOk,
            'integrity_fail' => $integrityFail,
            'integrity_unchecked' => $integrityUnchecked,
            'integrity_percent' => $this->percent($integrityOk, $checked),
            'integrity_ok_percent' => $this->percent($integrityOk, $total),
            'integrity_fail_percent' => $this->percent($integrityFail, $total),
            'integrity_unchecked_percent' => $this->percent($integrityUnchecked, $total),
            'uploads_today' => Document::query()->whereDate('created_at', today())->count(),
            'uploads_week' => Document::query()->where('created_at', '>=', now()->startOfWeek())->count(),
            'uploads_month' => Document::query()->where('created_at', '>=', now()->startOfMonth())->count(),
            'uploads_by_day' => $this->countsByDay(Document::query(), 'created_at', 7),
            'verifications_by_day' => $this->countsByDay(VerificationEvent::query(), 'created_at', 7),
            'activity_month' => $activityMonth,
            'activity_by_day' => $this->activityByMonth($activityMonth),
            'by_type' => $this->byType(),
            'by_user' => $this->byUser(),
            'recent_documents' => Document::query()->with('user')->latest('created_at')->limit(20)->get(),
            'recent_events' => VerificationEvent::query()->with('document')->latest('created_at')->limit(20)->get(),
            'recent_checks' => Document::query()->with('user')->whereNotNull('integrity_checked_at')->latest('integrity_checked_at')->limit(20)->get(),
            'top_verified' => $this->topVerified(),
            'users_count' => User::query()->count(),
        ];
    }

    public function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        $units = ['KB', 'MB', 'GB', 'TB'];
        $value = $bytes / 1024;

        foreach ($units as $unit) {
            if ($value < 1024) {
                return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.').' '.$unit;
            }
            $value /= 1024;
        }

        return rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.').' PB';
    }

    public function typeKey(?string $mime): string
    {
        $mime = strtolower((string) $mime);

        return match (true) {
            $mime === 'application/pdf' => 'pdf',
            in_array($mime, [
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ], true) => 'word',
            in_array($mime, ['image/png', 'image/jpeg', 'image/jpg'], true) => 'image',
            default => 'other_type',
        };
    }

    private function percent(int $part, int $whole): int
    {
        if ($whole === 0) {
            return 0;
        }

        return (int) round(($part / $whole) * 100);
    }

    /**
     * @return list<array{date: string, label: string, count: int, height: int}>
     */
    private function countsByDay($query, string $column, int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $rows = $query
            ->where($column, '>=', $start)
            ->selectRaw('DATE('.$column.') as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $series = [];
        $max = 1;

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->toDateString();
            $count = (int) ($rows[$key] ?? 0);
            $max = max($max, $count);
            $series[] = [
                'date' => $key,
                'label' => $date->format('d.m'),
                'count' => $count,
                'height' => 0,
            ];
        }

        foreach ($series as &$point) {
            $point['height'] = (int) round(($point['count'] / $max) * 100);
        }

        return $series;
    }

    /**
     * @return list<array{date: string, uploads: int, scans: int, count: int, level: int}>
     */
    private function activityByMonth(CarbonInterface $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();
        $days = (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1;
        $uploads = Document::query()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
        $events = VerificationEvent::query()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $series = [];
        $max = 1;

        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $date = $day->toDateString();
            $uploadCount = (int) ($uploads[$date] ?? 0);
            $scanCount = (int) ($events[$date] ?? 0);
            $count = $uploadCount + $scanCount;
            $max = max($max, $count);
            $series[] = [
                'date' => $day->format('d.m.Y'),
                'uploads' => $uploadCount,
                'scans' => $scanCount,
                'count' => $count,
                'level' => 0,
            ];
        }

        foreach ($series as &$point) {
            $point['level'] = $point['count'] === 0 ? 0 : (int) min(4, ceil(($point['count'] / $max) * 4));
        }

        return $series;
    }

    /**
     * @return list<array{key: string, count: int, bytes: int, bytes_label: string, percent: int, size_percent: int}>
     */
    private function byType(): array
    {
        $buckets = [
            'pdf' => ['count' => 0, 'bytes' => 0],
            'word' => ['count' => 0, 'bytes' => 0],
            'image' => ['count' => 0, 'bytes' => 0],
            'other_type' => ['count' => 0, 'bytes' => 0],
        ];

        $rows = Document::query()
            ->select('mime_type', DB::raw('COUNT(*) as total'), DB::raw('COALESCE(SUM(size_bytes), 0) as bytes'))
            ->groupBy('mime_type')
            ->get();

        foreach ($rows as $row) {
            $key = $this->typeKey($row->mime_type);
            $buckets[$key]['count'] += (int) $row->total;
            $buckets[$key]['bytes'] += (int) $row->bytes;
        }

        $totalCount = array_sum(array_column($buckets, 'count'));
        $totalBytes = array_sum(array_column($buckets, 'bytes'));
        $result = [];

        foreach ($buckets as $key => $bucket) {
            $result[] = [
                'key' => $key,
                'count' => $bucket['count'],
                'bytes' => $bucket['bytes'],
                'bytes_label' => $this->formatBytes($bucket['bytes']),
                'percent' => $this->percent($bucket['count'], $totalCount),
                'size_percent' => $this->percent($bucket['bytes'], $totalBytes),
            ];
        }

        return $result;
    }

    /**
     * @return list<array{name: string, count: int, percent: int}>
     */
    private function byUser(): array
    {
        $rows = Document::query()
            ->select('user_id', DB::raw('COUNT(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit(20)
            ->get();

        $users = User::query()->whereIn('id', $rows->pluck('user_id'))->get()->keyBy('id');
        $max = max(1, (int) $rows->max('total'));

        return $rows->map(function ($row) use ($users, $max) {
            $count = (int) $row->total;

            return [
                'name' => $users[$row->user_id]->name ?? __('titles.unknown_user'),
                'count' => $count,
                'percent' => (int) round(($count / $max) * 100),
            ];
        })->all();
    }

    private function topVerified()
    {
        return Document::query()
            ->with('user')
            ->withCount('verificationEvents')
            ->whereNotNull('token')
            ->orderByDesc('verification_events_count')
            ->limit(20)
            ->get();
    }
}
