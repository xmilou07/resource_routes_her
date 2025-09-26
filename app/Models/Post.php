<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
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
