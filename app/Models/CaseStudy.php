<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = [
        'title', 'slug', 'product_id', 'description', 'content', 'thumbnail',
    ];

    protected $files = ['thumbnail'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function page()
    {
        return $this->morphOne(Page::class, 'reference');
    }
}