<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'listing_type',
        'user_id',
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'start_date',
        'expiry_date',
        'status',
        'criteria',
        'allowed_users',
    ];

    protected $casts = [
        'start_date'     => 'datetime',
        'expiry_date'    => 'datetime',
        'discount_value' => 'decimal:2',
        'status'         => 'boolean',
    ];

    public function isValidForUser(?int $userId): bool
    {
        if ($this->criteria === 'all') {
            return true;
        }

        if ($this->criteria === 'new_user') {
            if (!$userId) {
                return false;
            }
            return !\App\Models\Appointment::where('customer_id', $userId)->exists();
        }

        if ($this->criteria === 'specific_users') {
            if (!$userId) {
                return false;
            }
            $allowed = json_decode($this->allowed_users ?? '[]', true);
            return in_array($userId, $allowed);
        }

        return false;
    }

    public function listing()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
