<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEventPlannerCash extends Model
{
    protected $table = 'b0048_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'paid_amount', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
