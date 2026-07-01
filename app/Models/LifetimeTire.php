<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LifetimeTire extends Model
{
    use HasFactory;

    protected $table = 'lifetime_tires';

    protected $guarded = [];

    protected $casts = [
        'KM Install' => 'integer',
        'Plan Life Time' => 'float',
        'Actual Life Time' => 'float',
        'Total Cost' => 'float',
        'Plan Cost/Hours' => 'float',
        'Actual Cost/Hours' => 'float',
        'Original Tread' => 'float',
        'Original Tread Cost' => 'float',
        'Remaining Tread' => 'float',
        'Tread Used' => 'float',
        'Remaining Value' => 'float',
        'TUR %' => 'float',
    ];
}
