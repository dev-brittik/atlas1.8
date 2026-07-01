<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'slug', 'sub_title', 'price', 'discount', 'product_id', 'status'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'package_services', 'package_id', 'service_id')->withTimestamps();
    }

}