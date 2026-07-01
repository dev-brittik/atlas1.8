<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    public $timestamp = true;

    protected $fillable = ['title', 'amount', 'project_id', 'payment_id', 'status'];

    public $casts = [
        'reference_items' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function payment()
    {
        return $this->belongsTo(PurchaseHistory::class, 'payment_id', 'id');
    }

    public function customer()
    {
        return Project::where('id', $this->project_id)->value('customer_id');
    }

    public function isPaid()
    {
        return PurchaseHistory::where('id', $this->payment_id)
            ->where('user_id', $this->customer())
            ->where('status', 1)
            ->exists();
    }
}