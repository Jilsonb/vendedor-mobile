<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Account;
use App\Models\User;
use App\Traits\CanEditWithinTime;

class Product extends Model
{
    use CanEditWithinTime;

    protected $fillable = [
        'name',
        'imei',
        'image_url',
        'ebay_item_id',
        'purchase_price_usd',
        'transport_usd',
        'exchange_rate',
        'purchase_price_kz',
        'card_fee',
        'card_purchase_fee_kz',
        'card_load_fee_kz',
        'bank_fees_kz',
        'vat_kz',
        'customs_fee',
        'other_costs',
        'total_cost',
        'sale_price_kz',
        'public_price_kz',
        'profit_kz',
        'operator_profit_percent',
        'status',
        'account_id',
        'created_by'
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
