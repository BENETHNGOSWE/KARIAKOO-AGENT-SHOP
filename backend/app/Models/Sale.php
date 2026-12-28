<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'sales';

    protected $guarded = [];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'total_pairs' => 'integer',
        'total_amount' => 'integer',
        'total_cost' => 'integer',
        'total_profit' => 'integer',
        'margin_pct' => 'float',
    ];
}
