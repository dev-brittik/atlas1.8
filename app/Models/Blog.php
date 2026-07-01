<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = [
        'title',
        'slug',
        'author_id',
        'category_id',
        'short_description',
        'tags',
        'read_time',
        'content',
        'thumbnail',
        'banner',
        'is_commentable',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'tags'           => 'array',
        'is_commentable' => 'boolean',
        'is_featured'    => 'boolean',
    ];

    protected $files = ['thumbnail', 'banner'];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function tags(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                return get_blog_tags($value);
            },
        );
    }
}
