<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'cover_image',
        'likes_count',
    ];

    // relasi: post dimiliki oleh user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
