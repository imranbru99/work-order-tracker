<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderTrackerParty extends Model
{
    protected $table = 'b0154_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'since_on', 'handler_name', 'balance_due'];

    protected $casts = ['since_on' => 'date', 'balance_due' => 'decimal:2'];
}
