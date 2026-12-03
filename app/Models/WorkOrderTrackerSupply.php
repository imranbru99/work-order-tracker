<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderTrackerSupply extends Model
{
    protected $table = 'b0154_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'next_delivery', 'contract_until', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
