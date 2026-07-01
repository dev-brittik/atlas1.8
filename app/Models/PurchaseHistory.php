<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseHistory extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'invoice',
        'user_id',
        'reference_type',
        'reference_items',
        'currency_id',
        'gateway_id',
        'coupon_id',
        'discount',
        'tax',
        'payable_amount',
        'commission',
        'transaction_details',
    ];

    protected $casts = [
        'reference_items' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function gateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'gateway_id', 'id');
    }

    public function reference()
    {
        return last(explode('\\', $this->reference_type));
    }

    public function reference_items($string = false)
    {
        $items = $this->reference_type::whereIn('id', $this->reference_ids())->get();
        return $string ? $items->pluck('title')->implode(', ') : $items->pluck('title')->toArray();
    }

    public function reference_ids()
    {
        return array_column($this->reference_items, 'id');
    }

    public function total_unit_price()
    {
        $unit_prices = array_column($this->reference_items, 'price');
        return array_sum($unit_prices);
    }

    public function total_unit_discount()
    {
        $unit_discounts = array_column($this->reference_items, 'discount');
        return array_sum($unit_discounts);
    }

}
