<?php

namespace App\Http\Controllers;

use App\Services\ArchiveStats;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private ArchiveStats $stats) {}

    public function overview(Request $request): View
    {
        return view('gentelella.index', [
            'stats' => $this->stats->snapshot($this->activityMonth($request->query('month'))),
        ]);
    }

    private function activityMonth(mixed $value): Carbon
    {
        $current = now()->startOfMonth();

        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}$/', $value)) {
            return $current;
        }

        try {
            $month = Carbon::createFromFormat('Y-m', $value)->startOfMonth();
        } catch (\Throwable) {
            return $current;
        }

        if ($month->format('Y-m') !== $value || $month->greaterThan($current)) {
            return $current;
        }

        return $month;
    }
}
