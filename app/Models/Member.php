<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable=
    [
        'name',
        'designation',
        'fb_url',
        'x_url',
        'in_url',
        'image',
        'status',
    ];
}
