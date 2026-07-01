<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomListings extends Model
{
    public function coupons()
    {
        return $this->morphMany(Coupon::class, 'listing');
    }

    public function scopeHasActiveCoupons($query)
    {
        return $query->whereHas('coupons', function ($q) {
            $q->where('status', true)
              ->where('start_date', '<=', now())
              ->where('expiry_date', '>=', now());
        });
    }
}
