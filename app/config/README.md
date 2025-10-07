# Database Configuration and Query Builder

This directory contains the core database configuration and query building system for the application.

## Files Overview

- **Database.php**: PDO-based database connection with singleton pattern
- **QueryBuilder.php**: Fluent query builder with method chaining
- **Model.php**: Base model class for ORM-like functionality

## Database Connection

The `Database` class provides a singleton PDO connection with proper error handling:

```php
use App\Config\Database;

// Get database instance
$db = Database::getInstance();

// Execute a query
$stmt = $db->execute("SELECT * FROM users WHERE id = ?", [1]);
$user = $stmt->fetch();
```

## Query Builder

The `QueryBuilder` class provides a fluent interface for building SQL queries:

### Basic Usage

```php
use App\Config\QueryBuilder;

$query = new QueryBuilder('users');
$users = $query->where('status', 'active')
               ->where('age', '>', 18)
               ->orderBy('created_at', 'desc')
               ->limit(10)
               ->get();
```

### Available Methods

#### SELECT Operations
- `select($columns)` - Set columns to select
- `get()` - Execute query and return all results
- `first()` - Execute query and return first result
- `count()` - Count matching records

#### WHERE Conditions
- `where($column, $operator, $value)` - Add WHERE condition
- `orWhere($column, $operator, $value)` - Add OR WHERE condition
- `whereIn($column, $values)` - WHERE IN condition
- `whereNotIn($column, $values)` - WHERE NOT IN condition
- `whereBetween($column, $value1, $value2)` - WHERE BETWEEN condition
- `whereNull($column)` - WHERE IS NULL
- `whereNotNull($column)` - WHERE IS NOT NULL

#### JOIN Operations
- `join($table, $first, $operator, $second)` - INNER JOIN
- `leftJoin($table, $first, $operator, $second)` - LEFT JOIN
- `rightJoin($table, $first, $operator, $second)` - RIGHT JOIN

#### Other Operations
- `orderBy($column, $direction)` - ORDER BY clause
- `groupBy($columns)` - GROUP BY clause
- `having($column, $operator, $value)` - HAVING clause
- `limit($limit, $offset)` - LIMIT clause
- `offset($offset)` - OFFSET clause

#### CRUD Operations
- `create($data)` - Insert new record
- `update($data, $id)` - Update record by ID
- `delete($id)` - Delete record by ID

## Model System

The `Model` class provides ORM-like functionality:

### Creating a Model

```php
use App\Config\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'email', 'phone'];
    protected $hidden = ['password'];
}
```

### Model Usage

```php
use App\Models\User;

// Create a new user
$user = User::create([
    'name' => 'Ali',
    'email' => 'ali@example.com',
    'phone' => '1234567890'
]);

// Find a user
$user = User::find(1);

// Update a user
User::update(1, ['name' => 'Veli']);

// Delete a user
User::deleteById(1);

// Fluent queries
$users = User::where('status', 'active')
             ->where('age', '>', 18)
             ->orderBy('created_at', 'desc')
             ->limit(10)
             ->get();

// Complex queries
$gmailUsers = User::where('email', 'like', '%gmail.com')->get();
```

### Model Instance Operations

```php
// Create model instance
$user = new User(['name' => 'Test User', 'email' => 'test@example.com']);

// Set additional attributes
$user->phone = '9876543210';
$user->status = 'active';

// Save to database
$user->save();

// Access attributes
echo $user->name; // Test User

// Convert to array
$userArray = $user->toArray();

// Convert to JSON
$userJson = $user->toJson();
```

## Features

### Security
- All queries use prepared statements
- SQL injection protection
- Proper parameter binding

### Error Handling
- Comprehensive error handling
- JSON error responses
- Error logging

### Performance
- Singleton database connection
- Efficient query building
- Minimal memory footprint

### Flexibility
- Fluent interface
- Method chaining
- Extensible design

## Examples

See `app/examples/usage_examples.php` for comprehensive usage examples covering all features.
