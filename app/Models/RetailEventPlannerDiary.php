<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerDiary extends Model
{
    protected $table = 'b0048_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'severity', 'witness_name', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
