<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerSupply extends Model
{
    protected $table = 'b0048_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'preferred', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
