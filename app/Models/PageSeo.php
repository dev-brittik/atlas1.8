<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = [
        'page_id',
        'is_static',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_robot',
        'canonical_url',
        'custom_url',
        'json_data',
        'og_title',
        'og_description',
        'og_image',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    protected $files = ['og_image'];

}
