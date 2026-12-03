<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerSupply extends Model
{
    protected $table = 'b0211_supply';

    protected $fillable = ['item_name', 'pack_qty', 'preferred', 'contact_name', 'contract_until', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
