<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);

        $years = $this->availableYears($year);

        $logs = CleaningLog::query()
            ->whereYear('start_time', $year)
            ->get(['cleaner_name', 'start_time', 'end_time']);

        // Initialise grids: cleaner => [month => value]
        $countGrid = [];   // number of logs
        $minutesGrid = []; // total worked minutes

        foreach ($logs as $log) {
            $name = $log->cleaner_name;
            $month = (int) $log->start_time->format('n');

            $countGrid[$name][$month] = ($countGrid[$name][$month] ?? 0) + 1;

            if ($log->end_time) {
                $mins = $log->start_time->diffInMinutes($log->end_time);
                $minutesGrid[$name][$month] = ($minutesGrid[$name][$month] ?? 0) + $mins;
            }
        }

        $cleaners = collect(array_keys($countGrid + $minutesGrid))->sort()->values();

        return view('admin.dashboard', [
            'year' => $year,
            'years' => $years,
            'cleaners' => $cleaners,
            'countGrid' => $countGrid,
            'minutesGrid' => $minutesGrid,
        ]);
    }

    protected function availableYears(int $current): array
    {
        $min = CleaningLog::min('start_time');
        $max = CleaningLog::max('start_time');

        $start = $min ? (int) date('Y', strtotime($min)) : $current;
        $end = $max ? (int) date('Y', strtotime($max)) : $current;

        $start = min($start, $current, now()->year);
        $end = max($end, $current, now()->year);

        return range($end, $start);
    }
}
