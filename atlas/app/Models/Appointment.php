<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'time', 'type', 'listing_type', 'listing_id', 'agent_id',
        'name', 'phone', 'email', 'message', 'status', 'customer_id',
        'zoom_link', 'aditional_information', 'form_builder',
        'coupon_code', 'coupon_id', 'discount_amount',
    ];

    public function coupon()
    {
        return $this->belongsTo(\App\Models\Coupon::class);
    }
}
