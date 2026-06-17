<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningLog;
use App\Models\Location;
use App\Models\LocationType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CleaningLogController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'cleaner' => $request->input('cleaner'),
            'month' => $request->input('month'),
            'year' => $request->input('year'),
            'type' => $request->input('type'),
            'location' => $request->input('location'),
        ];

        $query = CleaningLog::query()
            ->with(['location', 'locationType'])
            ->latest('start_time');

        if ($filters['cleaner']) {
            $query->where('cleaner_name', 'like', '%'.$filters['cleaner'].'%');
        }
        if ($filters['month']) {
            $query->whereMonth('start_time', $filters['month']);
        }
        if ($filters['year']) {
            $query->whereYear('start_time', $filters['year']);
        }
        if ($filters['type']) {
            $query->where('location_type_id', $filters['type']);
        }
        if ($filters['location']) {
            $query->where('location_id', $filters['location']);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.cleaning-logs', [
            'logs' => $logs,
            'filters' => $filters,
            'types' => LocationType::orderBy('type_name')->get(),
            'locations' => Location::orderBy('location_name')->get(),
            'years' => $this->availableYears(),
            'total' => $logs->total(),
        ]);
    }

    public function destroy(CleaningLog $log)
    {
        // Remove uploaded photos, but keep shared sample placeholders.
        foreach ([$log->image_before_path, $log->image_after_path] as $path) {
            if ($path && Str::startsWith($path, 'cleaning/') && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $log->delete();

        return back()->with('status', 'Log kebersihan berhasil dihapus.');
    }

    protected function availableYears(): array
    {
        $min = CleaningLog::min('start_time');
        $max = CleaningLog::max('start_time');

        $start = $min ? (int) date('Y', strtotime($min)) : (int) now()->year;
        $end = $max ? (int) date('Y', strtotime($max)) : (int) now()->year;

        return range(max($end, now()->year), min($start, now()->year));
    }
}
