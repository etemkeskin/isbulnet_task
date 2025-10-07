<?php

namespace App\Models;

use App\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'description', 'price', 'category_id', 'stock_quantity', 'is_active'];
    protected $hidden = [];
    protected $casts = [
        'price' => 'float',
        'category_id' => 'integer',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean'
    ];
    public $timestamps = true;

    /**
     * Get the category that owns the product
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * Get the order items for the product
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }

    /**
     * Get the orders for the product through order items
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'product_id', 'order_id');
    }

    /**
     * Scope for active products
     */
    public static function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for products in stock
     */
    public static function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }
}
