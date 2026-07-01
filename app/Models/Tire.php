<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tire extends Model
{
    /** @use HasFactory<\Database\Factories\TireFactory> */
    use HasFactory;

    protected $fillable = [
        'unit',
        'position',
        'serial_number',
        'brand',
        'size',
        'pattern',
        'status',
        'install_date',
        'actual_lifetime_hours',
        'total_cost',
        'condition',
        'usage_days',
    ];

    protected $casts = [
        'install_date' => 'date',
        'actual_lifetime_hours' => 'float',
        'total_cost' => 'float',
        'usage_days' => 'integer',
    ];
}
