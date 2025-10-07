# IsbulNet - PHP API Framework

A modern PHP API framework with ORM-like functionality, Docker support, and comprehensive CRUD operations.

## 🚀 Features

- **Modern PHP 8.2** with PDO and prepared statements
- **ORM-like Models** with relationships (belongsTo, hasOne, hasMany, belongsToMany)
- **Fluent Query Builder** with method chaining
- **JSON API** with comprehensive CRUD operations
- **Docker Support** with multi-service architecture
- **Eager Loading** for optimized database queries
- **RESTful API** with proper HTTP methods and status codes
- **Input Validation** and sanitization
- **Pagination** support
- **CORS** handling
- **Comprehensive Documentation**

## 📋 Table of Contents

- [Installation](#installation)
- [Quick Start](#quick-start)
- [API Documentation](#api-documentation)
- [Model Usage](#model-usage)
- [Database Schema](#database-schema)
- [Docker Setup](#docker-setup)
- [Examples](#examples)
- [Contributing](#contributing)

## 🛠️ Installation

### Prerequisites

- **PHP 8.2+** with PDO MySQL extension
- **MySQL 8.0+**
- **Composer** (for dependency management)
- **Docker & Docker Compose** (optional, for containerized setup)

### Option 1: Docker Installation (Recommended)

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd isbulnet
   ```

2. **Make scripts executable:**
   ```bash
   chmod +x docker/scripts/*.sh
   ```

3. **Start the application:**
   ```bash
   ./docker/scripts/start.sh
   ```

4. **Access the application:**
   - **Web Interface**: http://localhost
   - **API**: http://localhost/api
   - **PHPMyAdmin**: http://localhost:8080

### Option 2: Manual Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd isbulnet
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure database:**
   ```bash
   # Copy environment file
   cp docker/environment.example .env
   
   # Edit .env with your database credentials
   nano .env
   ```

4. **Set up the database:**
   ```sql
   -- Create database
   CREATE DATABASE isbulnet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   -- Import schema
   mysql -u root -p isbulnet < docker/mysql/init/01-init.sql
   ```

5. **Configure web server:**
   - Point document root to project directory
   - Ensure mod_rewrite is enabled (for Apache)
   - Configure PHP-FPM (for Nginx)

## 🚀 Quick Start

### 1. Basic API Usage

**Get all users:**
```bash
curl -X GET "http://localhost/api/users"
```

**Create a new user:**
```bash
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "age": 25,
    "status": "active"
  }'
```

**Update a user:**
```bash
curl -X PUT "http://localhost/api/users/1" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Updated",
    "age": 26
  }'
```

**Delete a user:**
```bash
curl -X DELETE "http://localhost/api/users/1"
```

### 2. Using Models in Code

```php
<?php
require_once 'app/Model.php';
require_once 'app/Models/User.php';

use App\Models\User;

// Create a user
$user = User::create([
    'name' => 'Jane Doe',
    'email' => 'jane@example.com',
    'age' => 30
]);

// Find a user
$user = User::find(1);

// Query users
$users = User::where('status', 'active')
             ->where('age', '>', 18)
             ->orderBy('created_at', 'desc')
             ->limit(10)
             ->get();

// Access relationships
$orders = $user->orders()->get();
$profile = $user->profile()->get();
```

## 📚 API Documentation

### Base URL
```
http://localhost/api
```

### Response Format
All API responses follow this JSON structure:
```json
{
    "status": 200,
    "success": true,
    "message": "Operation successful",
    "data": {
        // Response data
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### User Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/users` | Get all users (with pagination) |
| GET | `/api/users/{id}` | Get specific user |
| POST | `/api/users` | Create new user |
| PUT | `/api/users/{id}` | Update user |
| DELETE | `/api/users/{id}` | Delete user |
| GET | `/api/users/{id}/orders` | Get user's orders |
| GET | `/api/users/{id}/profile` | Get user's profile |
| POST | `/api/users/{id}/profile` | Create/update profile |

### Product Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/products` | Get all products (with filters) |
| GET | `/api/products/{id}` | Get specific product |
| POST | `/api/products` | Create new product |
| PUT | `/api/products/{id}` | Update product |
| DELETE | `/api/products/{id}` | Delete product |
| PATCH | `/api/products/{id}/stock` | Update product stock |
| GET | `/api/products/{id}/orders` | Get product's orders |

### Query Parameters

**Pagination:**
- `page` - Page number (default: 1)
- `limit` - Items per page (default: 10, max: 100)

**Users:**
- `search` - Search in name and email
- `status` - Filter by status (active, inactive, suspended)

**Products:**
- `search` - Search in name and description
- `category_id` - Filter by category
- `min_price` - Minimum price filter
- `max_price` - Maximum price filter
- `is_active` - Filter by active status

**Relationships:**
- `with` - Comma-separated list of relationships to load

### Example API Calls

**Get users with pagination and search:**
```bash
curl "http://localhost/api/users?page=1&limit=5&search=john&status=active"
```

**Get user with relationships:**
```bash
curl "http://localhost/api/users/1?with=orders,profile"
```

**Create a product:**
```bash
curl -X POST "http://localhost/api/products" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop",
    "description": "High-performance laptop",
    "price": 999.99,
    "category_id": 1,
    "stock_quantity": 50,
    "is_active": true
  }'
```

## 🗄️ Model Usage

### Creating Models

```php
<?php

namespace App\Models;

use App\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'category_id'];
    protected $hidden = [];
    protected $casts = [
        'price' => 'float',
        'category_id' => 'integer',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'product_id', 'order_id');
    }
}
```

### CRUD Operations

```php
// Create
$user = User::create(['name' => 'John', 'email' => 'john@example.com']);

// Read
$user = User::find(1);
$users = User::all();
$activeUsers = User::where('status', 'active')->get();

// Update
User::update(1, ['name' => 'Updated Name']);
$user->name = 'New Name';
$user->save();

// Delete
User::deleteById(1);
$user->delete();
```

### Relationships

```php
// One-to-Many
$orders = $user->orders()->get();
$newOrder = $user->orders()->create(['total_amount' => 99.99]);

// Many-to-One
$category = $product->category()->get();

// Many-to-Many
$products = $order->products()->get();
$order->products()->attach([1, 2, 3]);
$order->products()->sync([1, 4, 5]);

// Eager Loading
$users = User::with(['orders', 'profile'])->get();
$products = Product::with('category')->get();
```

### Query Builder

```php
// Complex queries
$users = User::where('status', 'active')
             ->where('age', '>', 18)
             ->whereIn('role', ['admin', 'user'])
             ->whereBetween('created_at', ['2024-01-01', '2024-12-31'])
             ->orderBy('created_at', 'desc')
             ->limit(10)
             ->get();

// Joins
$ordersWithUsers = Order::join('users', 'orders.user_id', 'users.id')
                        ->select(['orders.*', 'users.name as user_name'])
                        ->get();

// Aggregation
$totalUsers = User::count();
$avgAge = User::where('age', '>', 0)->avg('age');
```

## 🗃️ Database Schema

### Tables

- **users** - User management
- **categories** - Product categories
- **products** - Product catalog
- **orders** - Order management
- **order_items** - Order-product relationships (pivot table)
- **user_profiles** - User profile data
- **posts** - Blog/content posts
- **comments** - Post comments

### Sample Data

The database is automatically populated with sample data including:
- 3 sample users
- 3 product categories
- 4 sample products
- Complete relationship examples

## 🐳 Docker Setup

### Services

- **PHP 8.2 FPM** - Application server
- **Nginx** - Web server and reverse proxy
- **MySQL 8.0** - Database server
- **Redis** - Caching and session storage
- **PHPMyAdmin** - Database management

### Docker Commands

```bash
# Start all services
./docker/scripts/start.sh

# Stop all services
./docker/scripts/stop.sh

# View logs
./docker/scripts/logs.sh [service_name]

# Access shell
./docker/scripts/shell.sh [service_name]

# Restart services
./docker/scripts/restart.sh
```

### Production Deployment

```bash
# Use production configuration
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

For detailed Docker documentation, see [Docker_README.md](Docker_README.md).

## 📖 Examples

### API Testing with cURL

```bash
# Health check
curl http://localhost/api/health

# Get all users
curl http://localhost/api/users

# Create user
curl -X POST http://localhost/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","age":25}'

# Get user orders
curl http://localhost/api/users/1/orders

# Update product stock
curl -X PATCH http://localhost/api/products/1/stock \
  -H "Content-Type: application/json" \
  -d '{"quantity":100}'
```

### Using in PHP Code

```php
<?php
require_once 'app/Model.php';
require_once 'app/Models/User.php';
require_once 'app/Models/Product.php';

use App\Models\User;
use App\Models\Product;

// Create user and product
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'age' => 25
]);

$product = Product::create([
    'name' => 'Laptop',
    'price' => 999.99,
    'category_id' => 1
]);

// Query with relationships
$usersWithOrders = User::with('orders')->get();
$productsWithCategories = Product::with('category')->get();

// Complex queries
$activeUsersOver18 = User::where('status', 'active')
                         ->where('age', '>', 18)
                         ->orderBy('created_at', 'desc')
                         ->get();
```

## 🔧 Configuration

### Environment Variables

```env
# Database
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=isbulnet
DB_USERNAME=isbulnet_user
DB_PASSWORD=isbulnet_password

# Application
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Cache
REDIS_HOST=redis
REDIS_PORT=6379
```

### PHP Configuration

The application includes optimized PHP settings:
- Memory limit: 512M
- Max execution time: 300s
- File upload: 100M
- OPcache enabled
- Session storage in Redis

## 🛡️ Security Features

- **SQL Injection Protection** - All queries use prepared statements
- **Input Validation** - Comprehensive validation and sanitization
- **CORS Support** - Cross-origin resource sharing
- **Security Headers** - XSS protection, content type validation
- **Mass Assignment Protection** - Fillable attributes only
- **Hidden Attributes** - Sensitive data protection

## 🚀 Performance

- **Eager Loading** - Prevents N+1 query problems
- **Query Optimization** - Efficient database queries
- **Caching** - Redis integration for sessions and data
- **OPcache** - PHP bytecode caching
- **Connection Pooling** - Singleton database connections

## 📝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 🆘 Support

For support and questions:

1. Check the [API Documentation](#api-documentation)
2. Review the [Examples](#examples)
3. Check the [Docker Documentation](Docker_README.md)
4. Open an issue on GitHub

## 🎯 Roadmap

- [ ] Authentication & Authorization
- [ ] API Rate Limiting
- [ ] Database Migrations
- [ ] Unit Tests
- [ ] API Documentation Generator
- [ ] WebSocket Support
- [ ] GraphQL API
- [ ] Multi-language Support

---

**Happy Coding! 🚀**
