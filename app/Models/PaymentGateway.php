<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'title', 'identifier', 'api_keys', 'currency_id', 'description', 'test_mode', 'status',
    ];

    public $casts = [
        'api_keys' => 'array',
    ];
}
