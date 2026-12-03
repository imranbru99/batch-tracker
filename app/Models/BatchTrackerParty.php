<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerParty extends Model
{
    protected $table = 'b0211_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'due_on', 'money_amount', 'tax_amount'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
