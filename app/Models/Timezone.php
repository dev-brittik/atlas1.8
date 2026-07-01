<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timezone extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'gmt'];

}
