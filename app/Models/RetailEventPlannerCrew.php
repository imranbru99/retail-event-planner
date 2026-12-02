<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerCrew extends Model
{
    protected $table = 'b0048_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'skill_name', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
