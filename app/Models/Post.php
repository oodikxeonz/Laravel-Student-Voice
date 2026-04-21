<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo',
        'caption',
        'tagline',
        'tag_kategori',
        'likes_count',
        'repost_count',
        'tag_location',
    ];
}