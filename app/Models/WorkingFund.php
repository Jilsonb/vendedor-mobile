<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingFund extends Model
{
    protected $fillable = [
        'amount',
        'fund_date',
        'created_by',
    ];
}
