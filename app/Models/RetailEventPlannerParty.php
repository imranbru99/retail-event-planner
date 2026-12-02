<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerParty extends Model
{
    protected $table = 'b0048_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'window_end', 'renewal_on'];

    protected $casts = ['window_end' => 'datetime', 'renewal_on' => 'date'];
}
