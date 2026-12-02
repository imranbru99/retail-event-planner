<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerRecord extends Model
{
    protected $table = 'b0048_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'taxable_item', 'owner_name', 'opened_on'];

    protected $casts = ['taxable_item' => 'boolean', 'opened_on' => 'date'];
}
