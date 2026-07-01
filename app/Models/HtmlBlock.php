<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class HtmlBlock extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = [
        'title', 'content', 'thumbnail',
    ];

    protected $files = ['thumbnail'];
}