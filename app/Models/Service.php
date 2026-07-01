<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'description', 'price', 'product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_services', 'package_id', 'service_id')->withTimestamps();
    }
}