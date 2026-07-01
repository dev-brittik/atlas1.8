<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'slug', 'product_id', 'description', 'icon', 'order', 'status'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'topic_id', 'id')->orderBy('order', 'asc');
    }

}