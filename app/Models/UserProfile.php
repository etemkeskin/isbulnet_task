<?php

namespace App\Models;

use App\Model;

class UserProfile extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'bio', 'avatar', 'phone', 'address', 'date_of_birth'];
    protected $hidden = [];
    protected $casts = [
        'user_id' => 'integer',
        'date_of_birth' => 'string'
    ];
    public $timestamps = true;

    /**
     * Get the user that owns the profile
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
