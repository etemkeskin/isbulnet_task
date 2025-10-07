# Base Model Class Documentation

## Overview

The `Model` class is an abstract base class that provides ORM-like functionality for all model classes in the application. It offers a clean, intuitive interface for database operations with features like mass assignment protection, attribute casting, timestamps, and fluent query building.

## Key Features

- **ORM-like functionality** with intuitive syntax
- **Mass assignment protection** with fillable attributes
- **Attribute casting** for type safety
- **Automatic timestamps** (created_at, updated_at)
- **Fluent query building** with method chaining
- **Model state management** (exists, dirty tracking)
- **JSON serialization** with hidden attributes
- **Error handling** with exceptions

## Creating a Model

```php
<?php

namespace App\Models;

use App\Model;

class User extends Model
{
    protected $table = 'users';           // Table name
    protected $primaryKey = 'id';         // Primary key column
    protected $fillable = [               // Mass assignable attributes
        'name', 'email', 'phone', 'status', 'age'
    ];
    protected $hidden = ['password'];     // Hidden from JSON/arrays
    protected $casts = [                  // Attribute type casting
        'age' => 'integer',
        'status' => 'string'
    ];
    public $timestamps = true;            // Enable automatic timestamps
}
```

## Model Properties

### Table Configuration
- `$table`: The database table name (auto-generated from class name if not set)
- `$primaryKey`: The primary key column name (default: 'id')

### Mass Assignment Protection
- `$fillable`: Array of attributes that can be mass assigned
- `$hidden`: Array of attributes hidden from JSON/array conversion
- `$casts`: Array of attribute type casts

### Timestamps
- `$timestamps`: Enable automatic created_at/updated_at timestamps
- `const CREATED_AT`: Column name for created timestamp
- `const UPDATED_AT`: Column name for updated timestamp

## Static Methods (Model Operations)

### Create Operations
```php
// Create and save a new model
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'age' => 25
]);

// Create model instance without saving
$user = User::make(['name' => 'Jane Doe']);
$user->email = 'jane@example.com';
$user->save();
```

### Read Operations
```php
// Find by ID
$user = User::find(1);

// Find by ID or throw exception
$user = User::findOrFail(1);

// Find by ID or return new instance
$user = User::findOrNew(1);

// Get all models
$users = User::all();

// Get first model
$user = User::first();

// Get first model or throw exception
$user = User::firstOrFail();
```

### Update Operations
```php
// Update by ID
$updated = User::update(1, ['name' => 'Updated Name']);

// Update model instance
$user = User::find(1);
$user->name = 'New Name';
$user->save();
```

### Delete Operations
```php
// Delete by ID
$deleted = User::deleteById(1);

// Delete model instance
$user = User::find(1);
$user->delete();
```

## Fluent Query Builder

The Model class integrates with the QueryBuilder for complex queries:

```php
// Basic where conditions
$users = User::where('status', 'active')
             ->where('age', '>', 18)
             ->orderBy('created_at', 'desc')
             ->limit(10)
             ->get();

// Advanced queries
$users = User::whereIn('status', ['active', 'pending'])
             ->whereBetween('age', [18, 65])
             ->whereNotNull('email')
             ->orderBy('name', 'ASC')
             ->get();

// Joins
$ordersWithUsers = Order::join('users', 'orders.user_id', 'users.id')
                        ->select(['orders.*', 'users.name as user_name'])
                        ->get();

// Aggregation
$userCount = User::where('status', 'active')->count();
```

## Model Instance Operations

### Creating Instances
```php
// New instance with attributes
$user = new User(['name' => 'John', 'email' => 'john@example.com']);

// Set additional attributes
$user->phone = '1234567890';
$user->status = 'active';

// Save to database
$user->save();
```

### Attribute Access
```php
// Get attribute
$name = $user->name;

// Set attribute
$user->name = 'New Name';

// Check if attribute exists
if (isset($user->email)) {
    // Attribute exists
}

// Unset attribute
unset($user->temporary_field);
```

### Model State
```php
// Check if model exists in database
if ($user->exists) {
    // Model is saved in database
}

// Get changed attributes
$dirty = $user->getDirty();
// Returns array of changed attributes

// Sync original attributes
$user->syncOriginal();
// Updates the original attributes to current state
```

## Attribute Casting

Define automatic type casting for attributes:

```php
protected $casts = [
    'age' => 'integer',        // Cast to integer
    'price' => 'float',        // Cast to float
    'is_active' => 'boolean',  // Cast to boolean
    'metadata' => 'json',      // Cast to array (from JSON)
    'created_at' => 'string'   // Cast to string
];
```

Supported cast types:
- `int` / `integer`: Cast to integer
- `float` / `double`: Cast to float
- `bool` / `boolean`: Cast to boolean
- `string`: Cast to string
- `array`: Decode from JSON
- `json`: Decode from JSON

## Serialization

### To Array
```php
$userArray = $user->toArray();
// Returns array with hidden attributes removed
```

### To JSON
```php
$userJson = $user->toJson();
// Returns JSON string with hidden attributes removed

// Pretty print
$userJson = $user->toJson(JSON_PRETTY_PRINT);
```

### String Representation
```php
echo $user; // Automatically calls toJson()
```

## Mass Assignment Protection

### Fillable Attributes
```php
protected $fillable = ['name', 'email', 'phone'];
// Only these attributes can be mass assigned

$user = User::create([
    'name' => 'John',     // ✓ Allowed
    'email' => 'john@example.com', // ✓ Allowed
    'admin' => true       // ✗ Not fillable, ignored
]);
```

### Hidden Attributes
```php
protected $hidden = ['password', 'secret_key'];
// These attributes are hidden from JSON/array conversion

$userArray = $user->toArray();
// password and secret_key are not included
```

## Timestamps

### Automatic Timestamps
```php
public $timestamps = true; // Enable automatic timestamps

// When creating
$user = User::create(['name' => 'John']);
// Automatically sets created_at and updated_at

// When updating
$user->save();
// Automatically updates updated_at
```

### Custom Timestamp Columns
```php
const CREATED_AT = 'created_at';
const UPDATED_AT = 'updated_at';
// Customize timestamp column names
```

## Error Handling

### Exceptions
```php
// Find or fail
try {
    $user = User::findOrFail(99999);
} catch (Exception $e) {
    echo "User not found: " . $e->getMessage();
}

// First or fail
try {
    $user = User::firstOrFail();
} catch (Exception $e) {
    echo "No users found: " . $e->getMessage();
}
```

## Best Practices

### 1. Model Organization
```php
// Keep models in App\Models namespace
namespace App\Models;

use App\Model;

class Product extends Model
{
    // Model definition
}
```

### 2. Fillable Attributes
```php
// Always define fillable attributes for security
protected $fillable = [
    'name', 'description', 'price'
];

// Never use empty fillable array unless intentional
// protected $fillable = []; // Allows mass assignment to any attribute
```

### 3. Hidden Attributes
```php
// Hide sensitive information
protected $hidden = ['password', 'api_key', 'secret_token'];
```

### 4. Attribute Casting
```php
// Use casting for type safety
protected $casts = [
    'price' => 'float',
    'is_active' => 'boolean',
    'metadata' => 'json'
];
```

### 5. Query Scopes
```php
// Add custom query methods
public static function scopeActive($query)
{
    return $query->where('is_active', true);
}

// Usage
$activeProducts = Product::active()->get();
```

## Example Models

### User Model
```php
class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'phone', 'status', 'age'];
    protected $hidden = ['password'];
    protected $casts = [
        'age' => 'integer',
        'status' => 'string'
    ];
}
```

### Product Model
```php
class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'category_id'];
    protected $casts = [
        'price' => 'float',
        'category_id' => 'integer',
        'is_active' => 'boolean'
    ];
    
    public static function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
```

### Order Model
```php
class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['user_id', 'total_amount', 'status'];
    protected $casts = [
        'user_id' => 'integer',
        'total_amount' => 'float',
        'status' => 'string'
    ];
    
    public static function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
```

This base Model class provides a solid foundation for all your model classes, offering Laravel-like functionality with clean, intuitive syntax.
