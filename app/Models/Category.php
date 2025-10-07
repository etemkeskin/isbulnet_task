<?php

namespace App\Models;

use App\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'description', 'parent_id', 'is_active'];
    protected $hidden = [];
    protected $casts = [
        'parent_id' => 'integer',
        'is_active' => 'boolean'
    ];
    public $timestamps = true;

    /**
     * Get the products for the category
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    /**
     * Get the parent category
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    /**
     * Get the child categories
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    /**
     * Scope for active categories
     */
    public static function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
