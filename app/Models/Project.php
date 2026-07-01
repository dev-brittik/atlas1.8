<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public $timestamps = true;

    public $fillable = [
        'title', 'slug', 'code', 'product_id', 'budget', 'customer_id', 'incharge_user', 'timeline', 'description', 'message', 'resources', 'status',
    ];

    public $casts = [
        'resources' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function in_charge()
    {
        return $this->belongsTo(User::class, 'incharge_user', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class, 'project_id', 'id');
    }

    public function client_paid_amount($payment_ids)
    {
        if(!isset($this->customer->id)){
            return 0;
        }

        return PurchaseHistory::whereIn('id', $payment_ids)
                ->where('user_id', $this->customer->id)
                ->where('status', 1)
                ->sum('payable_amount');
    }
}
