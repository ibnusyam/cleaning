<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningLog;
use App\Models\Location;
use App\Models\LocationType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonthlyReportController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $type = $request->input('type');

        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        $locationQuery = Location::query()->with('locationType')->orderBy('location_name');
        if ($type) {
            $locationQuery->where('location_type_id', $type);
        }
        $locations = $locationQuery->get();

        $logQuery = CleaningLog::query()
            ->whereYear('start_time', $year)
            ->whereMonth('start_time', $month);
        if ($type) {
            $logQuery->where('location_type_id', $type);
        }

        // grid[location_id][day] = true when cleaned
        $grid = [];
        foreach ($logQuery->get(['location_id', 'start_time']) as $log) {
            $day = (int) $log->start_time->format('j');
            $grid[$log->location_id][$day] = true;
        }

        return view('admin.monthly-report', [
            'year' => $year,
            'month' => $month,
            'type' => $type,
            'daysInMonth' => $daysInMonth,
            'locations' => $locations,
            'grid' => $grid,
            'types' => LocationType::orderBy('type_name')->get(),
            'years' => $this->availableYears($year),
        ]);
    }

    protected function availableYears(int $current): array
    {
        $min = CleaningLog::min('start_time');
        $max = CleaningLog::max('start_time');

        $start = $min ? (int) date('Y', strtotime($min)) : $current;
        $end = $max ? (int) date('Y', strtotime($max)) : $current;

        return range(max($end, $current, now()->year), min($start, $current, now()->year));
    }
}
