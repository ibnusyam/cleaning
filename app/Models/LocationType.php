<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationType extends Model
{
    protected $fillable = ['type_name', 'description'];

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function cleaningLogs()
    {
        return $this->hasMany(CleaningLog::class);
    }
}
