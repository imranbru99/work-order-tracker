<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderTrackerCrew extends Model
{
    protected $table = 'b0154_crew';

    protected $fillable = ['crew_name', 'skill_name', 'overtime_ok', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
