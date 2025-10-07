<?php

namespace App\Models;

use App\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'total_amount', 'status', 'shipping_address', 'notes'];
    protected $hidden = [];
    protected $casts = [
        'user_id' => 'integer',
        'total_amount' => 'float',
        'status' => 'string',
        'shipping_address' => 'json',
        'notes' => 'string'
    ];
    public $timestamps = true;

    /**
     * Get the user that owns the order
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the order items for the order
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    /**
     * Get the products for the order through order items
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id');
    }

    /**
     * Scope for completed orders
     */
    public static function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for pending orders
     */
    public static function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Get orders by user
     */
    public static function byUser($userId)
    {
        return static::where('user_id', $userId);
    }
}
