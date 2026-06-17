<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CleaningLog extends Model
{
    protected $fillable = [
        'user_id',
        'cleaner_name',
        'location_id',
        'location_type_id',
        'start_time',
        'end_time',
        'image_before_path',
        'image_after_path',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function locationType()
    {
        return $this->belongsTo(LocationType::class);
    }

    /**
     * Duration in minutes between start and end time.
     */
    public function getDurationMinutesAttribute(): ?int
    {
        if (! $this->end_time) {
            return null;
        }

        return $this->start_time->diffInMinutes($this->end_time);
    }

    /**
     * Human friendly duration, e.g. "1 jam 5 menit" or "20 menit".
     */
    public function getDurationLabelAttribute(): string
    {
        $minutes = $this->duration_minutes;

        if ($minutes === null) {
            return '-';
        }

        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($hours > 0 && $mins > 0) {
            return "{$hours} jam {$mins} menit";
        }
        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$mins} menit";
    }
}
