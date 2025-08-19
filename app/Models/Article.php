<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable=
    [
        'title',
        'author',
        'content',
        'image',
        'status',
        'category_id'
    ];

}
