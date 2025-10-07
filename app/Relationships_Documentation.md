# Relationships Documentation

## Overview

The Model class now supports comprehensive relationship handling including `belongsTo`, `hasOne`, `hasMany`, `belongsToMany`, and eager loading with the `with()` method. This provides Laravel-like relationship functionality for your models.

## Relationship Types

### 1. belongsTo (Many-to-One)

A `belongsTo` relationship defines a many-to-one relationship where the current model belongs to another model.

```php
class Order extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
```

**Usage:**
```php
$order = Order::find(1);
$user = $order->user(); // Get the relationship object
$user = $order->user()->get(); // Get the actual user model

// Or access directly (if relationship is loaded)
$user = $order->user;
```

**Parameters:**
- `$related`: The related model class
- `$foreignKey`: The foreign key in the current model (default: `{model}_id`)
- `$ownerKey`: The primary key in the related model (default: `id`)
- `$relation`: The relationship name (auto-detected)

### 2. hasOne (One-to-One)

A `hasOne` relationship defines a one-to-one relationship where the current model has one related model.

```php
class User extends Model
{
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'id');
    }
}
```

**Usage:**
```php
$user = User::find(1);
$profile = $user->profile()->get(); // Get the profile

// Create related model
$profile = $user->profile()->create([
    'bio' => 'Software developer',
    'avatar' => 'avatar.jpg'
]);
```

**Parameters:**
- `$related`: The related model class
- `$foreignKey`: The foreign key in the related model (default: `{model}_id`)
- `$localKey`: The primary key in the current model (default: `id`)

### 3. hasMany (One-to-Many)

A `hasMany` relationship defines a one-to-many relationship where the current model has many related models.

```php
class User extends Model
{
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'id');
    }
}
```

**Usage:**
```php
$user = User::find(1);
$orders = $user->orders()->get(); // Get all orders

// Create related model
$order = $user->orders()->create([
    'total_amount' => 99.99,
    'status' => 'pending'
]);

// Count related models
$orderCount = $user->orders()->count();

// Check if any exist
$hasOrders = $user->orders()->exists();
```

**Methods available:**
- `get()`: Get all related models
- `create($attributes)`: Create a new related model
- `count()`: Count related models
- `exists()`: Check if any related models exist
- `first()`: Get the first related model
- `last()`: Get the last related model
- `update($attributes)`: Update all related models
- `delete()`: Delete all related models

### 4. belongsToMany (Many-to-Many)

A `belongsToMany` relationship defines a many-to-many relationship through a pivot table.

```php
class Order extends Model
{
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id');
    }
}
```

**Usage:**
```php
$order = Order::find(1);
$products = $order->products()->get(); // Get all products

// Attach products
$order->products()->attach([1, 2, 3]);

// Detach products
$order->products()->detach([2, 3]);

// Sync products (replace all)
$order->products()->sync([1, 4, 5]);

// Toggle attachment
$result = $order->products()->toggle([1, 2]);
// Returns: ['attached' => [1], 'detached' => [2]]

// Check if attached
$hasProduct = $order->products()->has(1);
```

**Parameters:**
- `$related`: The related model class
- `$table`: The pivot table name (auto-generated if not provided)
- `$foreignKey`: The foreign key for the current model (default: `{model}_id`)
- `$relatedKey`: The foreign key for the related model (default: `{related}_id`)
- `$relation`: The relationship name (auto-detected)

## Eager Loading

Eager loading allows you to load relationships in a single query to avoid the N+1 problem.

### Basic Eager Loading

```php
// Load users with their orders
$users = User::with('orders')->get();

foreach ($users as $user) {
    echo $user->name . " has " . count($user->orders) . " orders\n";
}
```

### Multiple Relationships

```php
// Load multiple relationships
$users = User::with(['orders', 'profile'])->get();
```

### Nested Eager Loading

```php
// Load nested relationships
$orders = Order::with(['user.profile', 'products'])->get();

foreach ($orders as $order) {
    echo "Order by " . $order->user->name . "\n";
    echo "User bio: " . $order->user->profile->bio . "\n";
    echo "Products: " . count($order->products) . "\n";
}
```

### Conditional Eager Loading

```php
// Load relationships conditionally
$users = User::with(['orders' => function($query) {
    $query->where('status', 'completed');
}])->get();
```

## Relationship Methods

### Creating Related Models

```php
// Through hasMany relationship
$order = $user->orders()->create([
    'total_amount' => 99.99,
    'status' => 'pending'
]);

// Through hasOne relationship
$profile = $user->profile()->create([
    'bio' => 'Software developer',
    'avatar' => 'avatar.jpg'
]);
```

### Updating Related Models

```php
// Update all related models
$user->orders()->update(['status' => 'completed']);

// Update specific related model
$user->profile()->update(['bio' => 'Updated bio']);
```

### Deleting Related Models

```php
// Delete all related models
$user->orders()->delete();

// Delete specific related model
$user->profile()->delete();
```

## Model Examples with Relationships

### User Model

```php
class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'phone', 'status', 'age'];
    protected $hidden = ['password'];

    // One-to-one relationship
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'id');
    }

    // One-to-many relationship
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'id');
    }

    // One-to-many relationship
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'id');
    }
}
```

### Order Model

```php
class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['user_id', 'total_amount', 'status'];

    // Many-to-one relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // One-to-many relationship
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    // Many-to-many relationship
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id');
    }
}
```

### Product Model

```php
class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'category_id'];

    // Many-to-one relationship
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // One-to-many relationship
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }

    // Many-to-many relationship
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'product_id', 'order_id');
    }
}
```

## Advanced Usage Examples

### Complex Queries with Relationships

```php
// Get users with their completed orders and order products
$users = User::with(['orders' => function($query) {
    $query->where('status', 'completed');
}, 'orders.products'])->get();

// Get products with their categories and order count
$products = Product::with(['category', 'orderItems.order'])
    ->where('is_active', true)
    ->get();
```

### Relationship Constraints

```php
// Load users who have orders
$usersWithOrders = User::whereHas('orders')->get();

// Load users with more than 5 orders
$powerUsers = User::whereHas('orders', function($query) {
    $query->having('COUNT(*)', '>', 5);
})->get();

// Load products that have been ordered
$orderedProducts = Product::whereHas('orders')->get();
```

### Dynamic Relationships

```php
// Load relationships dynamically
$relations = ['orders', 'profile'];
$users = User::with($relations)->get();

// Conditional relationship loading
$users = User::with([
    'orders' => function($query) {
        $query->where('status', 'pending');
    },
    'profile' => function($query) {
        $query->where('is_active', true);
    }
])->get();
```

## Performance Considerations

### Eager Loading Benefits

1. **Avoids N+1 Problem**: Load all relationships in single queries
2. **Reduces Database Calls**: Minimize round trips to database
3. **Improves Performance**: Especially with large datasets

### Best Practices

1. **Always use eager loading** when accessing relationships in loops
2. **Load only needed relationships** to avoid unnecessary data
3. **Use constraints** on eager loading to filter related data
4. **Consider pagination** for large relationship datasets

### Example: N+1 Problem vs Eager Loading

```php
// BAD: N+1 Problem
$users = User::all();
foreach ($users as $user) {
    $orders = $user->orders()->get(); // N+1 queries!
}

// GOOD: Eager Loading
$users = User::with('orders')->get(); // Only 2 queries total
foreach ($users as $user) {
    $orders = $user->orders; // No additional queries
}
```

## Relationship Configuration

### Custom Foreign Keys

```php
class Post extends Model
{
    // Custom foreign key
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    // Custom local key
    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id', 'custom_id');
    }
}
```

### Custom Pivot Tables

```php
class User extends Model
{
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }
}
```

### Auto-Generated Table Names

The system automatically generates pivot table names by combining model names in alphabetical order:

```php
// User and Role models -> 'role_user' table
// Product and Order models -> 'order_product' table
// Category and Product models -> 'category_product' table
```

## Error Handling

### Relationship Not Found

```php
try {
    $user = User::findOrFail(999);
    $orders = $user->orders()->get();
} catch (Exception $e) {
    echo "User not found: " . $e->getMessage();
}
```

### Invalid Relationship

```php
// This will throw an exception if the relationship method doesn't exist
$user = User::find(1);
$invalid = $user->nonExistentRelationship()->get();
```

## Database Schema Examples

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    status VARCHAR(50),
    age INT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Orders Table
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10,2),
    status VARCHAR(50),
    shipping_address JSON,
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Products Table
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    description TEXT,
    price DECIMAL(10,2),
    category_id INT,
    stock_quantity INT,
    is_active BOOLEAN,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

### Pivot Table (order_items)
```sql
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

This relationship system provides comprehensive ORM functionality similar to Laravel's Eloquent, allowing you to work with related data efficiently and intuitively.
