<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    protected $table = 'post_items';

    protected $fillable = [
        'address',
        'title',
        'content',
    ];

    protected $hidden = [
        'id'
    ];
}
