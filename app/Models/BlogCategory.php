<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'title',
        'slug',
    ];
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'author_id');
    }
}
