<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderTrackerCash extends Model
{
    protected $table = 'b0154_cash';

    protected $fillable = ['money_title', 'paid_amount', 'chase_on', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
