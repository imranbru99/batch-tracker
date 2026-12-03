<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerCrew extends Model
{
    protected $table = 'b0211_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'station_name', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
