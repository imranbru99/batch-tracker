<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchTrackerRecord extends Model
{
    protected $table = 'b0211_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'opened_on', 'quantity_count', 'tax_amount'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
