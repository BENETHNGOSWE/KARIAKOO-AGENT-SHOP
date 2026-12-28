<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    protected $table = 'movements';

    protected $guarded = [];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'qty_in' => 'integer',
        'qty_out' => 'integer',
        'unit_cost' => 'integer',
    ];
}
