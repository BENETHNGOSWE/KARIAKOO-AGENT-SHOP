<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchases';

    protected $guarded = [];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'purchased_date' => 'date:Y-m-d',
        'qty' => 'integer',
        'unit_cost' => 'integer',
        'total_purchase' => 'integer',
        'extra_costs' => 'integer',
        'landed_unit_cost' => 'integer',
        'total_landed_cost' => 'integer',
    ];
}
