<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['location_name', 'location_type_id'];

    public function locationType()
    {
        return $this->belongsTo(LocationType::class);
    }

    public function cleaningLogs()
    {
        return $this->hasMany(CleaningLog::class);
    }
}
