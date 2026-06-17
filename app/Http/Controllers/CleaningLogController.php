<?php

namespace App\Http\Controllers;

use App\Models\CleaningLog;
use App\Models\Location;
use App\Models\LocationType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CleaningLogController extends Controller
{
    /**
     * CS cleaning-log submission form.
     */
    public function create()
    {
        $locationTypes = LocationType::orderBy('type_name')->get();

        return view('cs.create', [
            'locationTypes' => $locationTypes,
            'cleanerName' => auth()->user()->name,
        ]);
    }

    /**
     * Return locations for a given type (used by the dependent dropdown).
     */
    public function locationsByType(LocationType $type)
    {
        return $type->locations()
            ->orderBy('location_name')
            ->get(['id', 'location_name']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cleaner_name' => ['required', 'string', 'max:255'],
            'location_type_id' => ['required', 'exists:location_types,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after_or_equal:start_time'],
            'image_before' => ['required', 'image', 'max:5120'],
            'image_after' => ['nullable', 'image', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ], [
            'image_before.required' => 'Foto sebelum wajib diisi.',
            'end_time.after_or_equal' => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        // Ensure the chosen location belongs to the chosen type.
        $location = Location::findOrFail($data['location_id']);
        if ((int) $location->location_type_id !== (int) $data['location_type_id']) {
            return back()
                ->withErrors(['location_id' => 'Lokasi detail tidak sesuai dengan tipe lokasi.'])
                ->withInput();
        }

        $today = Carbon::today();
        $start = $today->copy()->setTimeFromTimeString($data['start_time']);
        $end = ! empty($data['end_time'])
            ? $today->copy()->setTimeFromTimeString($data['end_time'])
            : null;

        $beforePath = $request->file('image_before')->store('cleaning/before', 'public');
        $afterPath = $request->hasFile('image_after')
            ? $request->file('image_after')->store('cleaning/after', 'public')
            : null;

        CleaningLog::create([
            'user_id' => auth()->id(),
            'cleaner_name' => $data['cleaner_name'],
            'location_id' => $data['location_id'],
            'location_type_id' => $data['location_type_id'],
            'start_time' => $start,
            'end_time' => $end,
            'image_before_path' => $beforePath,
            'image_after_path' => $afterPath,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('cs.logs.create')
            ->with('status', 'Log kebersihan berhasil dikirim. Terima kasih!');
    }
}
