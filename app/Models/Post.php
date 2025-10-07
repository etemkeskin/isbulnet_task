<?php

namespace App\Models;

use App\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'title', 'content', 'status', 'published_at'];
    protected $hidden = [];
    protected $casts = [
        'user_id' => 'integer',
        'status' => 'string',
        'published_at' => 'string'
    ];
    public $timestamps = true;

    /**
     * Get the user that owns the post
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the comments for the post
     */
    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id', 'id');
    }

    /**
     * Scope for published posts
     */
    public static function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for draft posts
     */
    public static function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
