<?php

namespace App\Models;

use App\Traits\HandleFiles;
use Illuminate\Database\Eloquent\Model;

class Webinar extends Model
{
    use HandleFiles;

    public $timestamps = true;

    protected $fillable = ['title', 'slug', 'host', 'link', 'publish_date', 'description', 'thumbnail', 'status'];

    protected $files = ['thumbnail'];
}