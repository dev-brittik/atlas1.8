<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelListing extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    public function cityToCity()
    {
        return $this->belongsTo(City::class,'city','id');
    }

    public function countryToCountry()
    {
        return $this->belongsTo(Country::class,'country','id');
    }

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
