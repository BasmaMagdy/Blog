<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'body',
        'user_id',
        'tags',
        'expires_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'expires_at' => 'datetime'
    ];

    protected static function booted()
    {
        static::creating(function ($post) {
            $post->expires_at = now()->addHours(24);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }
}