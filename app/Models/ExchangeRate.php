<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = [
        'rate',
        'rate_date',
        'created_by',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'rate_date' => 'date',
    ];
}