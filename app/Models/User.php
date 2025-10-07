<?php

namespace App\Models;

use App\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'email', 'phone', 'status', 'age', 'password'];
    protected $hidden = ['password'];
    protected $casts = [
        'age' => 'integer',
        'status' => 'string',
        'created_at' => 'string',
        'updated_at' => 'string'
    ];
    public $timestamps = true;

    /**
     * Get the orders for the user
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'id');
    }

    /**
     * Get the profile for the user
     */
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'id');
    }

    /**
     * Get the posts for the user
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'id');
    }
}
