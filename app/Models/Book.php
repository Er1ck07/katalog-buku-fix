<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'year',
        'genre',
        'description',
        'cover_image',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
}