<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerDiary extends Model
{
    protected $table = 'b0211_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'severity', 'public_flag', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
