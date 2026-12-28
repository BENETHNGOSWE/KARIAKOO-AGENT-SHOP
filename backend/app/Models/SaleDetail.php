<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $table = 'sale_details';

    protected $guarded = [];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'integer',
        'revenue' => 'integer',
        'unit_cost' => 'integer',
        'cost_total' => 'integer',
        'profit' => 'integer',
    ];
}
