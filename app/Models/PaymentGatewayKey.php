<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGatewayKey extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'user_id', 'gateway_id', 'keys',
    ];

    public function gateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'gateway_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    protected $casts = [
        'keys' => 'array',
    ];

}