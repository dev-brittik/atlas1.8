<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'slug', 'topic_id', 'content', 'order', 'status'];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function loadContent()
    {
        if(str_contains($this->content, 'upload/articles')){
            $storage_path = asset('upload/articles');
            return str_replace('upload/articles', $storage_path, $this->content);
        }
    }
}
