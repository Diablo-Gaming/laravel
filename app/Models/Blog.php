<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'title',
        'description'
    ];

    public $timestamps = false;
}
