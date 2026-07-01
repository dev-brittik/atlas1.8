<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'title', 'slug', 'route', 'is_html_block', 'reference_id', 'reference_type', 'description',
    ];

    public function reference_type()
    {
        return last(explode('\\', strtolower($this->reference_type)));
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'reference_id', 'id');
    }

    public function seo()
    {
        return $this->hasOne(PageSeo::class);
    }
}