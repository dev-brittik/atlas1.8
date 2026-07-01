<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = [
        'title',
        'slug',
        'sub_title',
        'description',
        'color',
        'icon',
        'directory',
        'price',
        'order',
        'is_doc_visible',
        'status',
        'purchase_link',
        'demo_link',
    ];

    protected $files = ['icon'];

    public function topics()
    {
        return $this->hasMany(Topic::class, 'product_id', 'id')->orderBy('order', 'asc');
    }

    public function articles()
    {
        return $this->hasManyThrough(Article::class, Topic::class, 'product_id', 'topic_id');
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'product_id', 'id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'product_id', 'id');
    }

    public function pages()
    {
        return $this->morphMany(Page::class, 'reference');
    }
}