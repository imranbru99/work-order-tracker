<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderTrackerRecord extends Model
{
    protected $table = 'b0154_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'unit_cost', 'reference_code', 'money_amount'];

    protected $casts = ['unit_cost' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
