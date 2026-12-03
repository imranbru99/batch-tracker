<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerCash extends Model
{
    protected $table = 'b0211_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'money_state', 'reference_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
