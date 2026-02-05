<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CanEditWithinTime;

class Sale extends Model
{
    use CanEditWithinTime;

    protected $fillable = [
        'product_id',
        'account_id',
        'sale_price',
        'type',
        'installments',
        'installment_value',
        'paid_amount',
        'remaining_amount',
        'customer_name',
        'operator_profit_percent',
        'operator_profit_kz',
        'created_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getProfitAttribute()
    {
        if (!$this->product) {
            return 0;
        }

        return $this->sale_price - $this->product->cost_price;
    }
}
