# Troubleshooting Guide

## Autoloader Issues

### Problem: "Class 'App\Config\QueryBuilder' not found"

This error occurs when the autoloader cannot find the required classes. Here are the solutions:

#### Solution 1: Generate Composer Autoloader

```bash
# Run composer install to generate autoloader
composer install

# Or regenerate the autoloader
composer dump-autoload
```

#### Solution 2: Check File Structure

Ensure your file structure is correct:
```
app/
├── Config/
│   ├── Database.php
│   └── QueryBuilder.php
├── Controllers/
│   ├── BaseController.php
│   ├── UserController.php
│   └── ProductController.php
├── Models/
│   ├── User.php
│   ├── Product.php
│   └── ...
├── Model.php
└── Router.php
```

#### Solution 3: Use Bootstrap File

The project now includes a `bootstrap.php` file that handles autoloading. Make sure your API files use it:

```php
<?php
require_once __DIR__ . '/bootstrap.php';
// ... rest of your code
```

#### Solution 4: Test Autoloader

Visit `http://localhost/test-autoloader.php` to check if the autoloader is working correctly.

## API Routing Issues

### Problem: API endpoints return the main page instead of API responses

#### Solution 1: Check Nginx Configuration

The Nginx configuration has been updated to properly handle API routes. Restart Docker containers:

```bash
docker-compose down
docker-compose up -d
```

#### Solution 2: Test Simple API

Use the simple API to test basic functionality:
- `http://localhost/api-simple/health`
- `http://localhost/api-simple/test`
- `http://localhost/api-simple/classes`

#### Solution 3: Check Route Registration

Visit `http://localhost/api-debug.php/health` to see debug information about routes and request handling.

## Docker Issues

### Problem: Containers not starting or API not accessible

#### Solution 1: Check Container Status

```bash
docker-compose ps
```

#### Solution 2: Check Logs

```bash
# Check all logs
docker-compose logs

# Check specific service logs
docker-compose logs nginx
docker-compose logs app
docker-compose logs mysql
```

#### Solution 3: Restart Services

```bash
# Restart all services
docker-compose restart

# Or restart specific service
docker-compose restart nginx
docker-compose restart app
```

#### Solution 4: Rebuild Containers

```bash
# Rebuild and restart
docker-compose down
docker-compose build
docker-compose up -d
```

## Database Issues

### Problem: Database connection errors

#### Solution 1: Check Database Service

```bash
# Check if MySQL is running
docker-compose ps mysql

# Check MySQL logs
docker-compose logs mysql
```

#### Solution 2: Test Database Connection

```bash
# Access MySQL container
docker-compose exec mysql mysql -u root -p

# Test connection from PHP container
docker-compose exec app php -r "
try {
    \$pdo = new PDO('mysql:host=mysql;dbname=isbulnet', 'isbulnet_user', 'isbulnet_password');
    echo 'Database connection successful!';
} catch (Exception \$e) {
    echo 'Database connection failed: ' . \$e->getMessage();
}
"
```

#### Solution 3: Reset Database

```bash
# Stop containers and remove volumes
docker-compose down -v

# Start containers (will recreate database)
docker-compose up -d
```

## Testing Endpoints

### Step-by-Step Testing

1. **Test Basic Connectivity:**
   ```bash
   curl http://localhost
   ```

2. **Test Simple API:**
   ```bash
   curl http://localhost/api-simple/health
   ```

3. **Test Autoloader:**
   ```bash
   curl http://localhost/test-autoloader.php
   ```

4. **Test Main API:**
   ```bash
   curl http://localhost/api/health
   ```

5. **Test Users Endpoint:**
   ```bash
   curl http://localhost/api/users
   ```

### Debug Tools

- **Autoloader Test:** `http://localhost/test-autoloader.php`
- **API Test:** `http://localhost/test-api.php`
- **Debug API:** `http://localhost/api-debug.php/health`
- **Simple API:** `http://localhost/api-simple/health`

## Common Error Messages

### "Class not found" Errors

**Cause:** Autoloader not working or files missing
**Solution:** Run `composer install` and check file structure

### "Route not found" Errors

**Cause:** Nginx configuration or routing issues
**Solution:** Restart Docker containers and check Nginx logs

### "Database connection failed" Errors

**Cause:** MySQL not running or wrong credentials
**Solution:** Check MySQL container status and logs

### "500 Internal Server Error"

**Cause:** PHP errors or missing dependencies
**Solution:** Check PHP logs with `docker-compose logs app`

## Manual Setup (Non-Docker)

If you're not using Docker, ensure:

1. **PHP 8.2+** with PDO MySQL extension
2. **MySQL 8.0+** running and accessible
3. **Web server** (Apache/Nginx) properly configured
4. **Composer** installed and autoloader generated
5. **File permissions** set correctly

### Apache Configuration

Create `.htaccess` file in project root:
```apache
RewriteEngine On

# Handle API routes
RewriteCond %{REQUEST_URI} ^/api/.*$
RewriteRule ^api/.*$ api.php [QSA,L]

# Handle main application
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

### Nginx Configuration

Add to your Nginx site configuration:
```nginx
location /api {
    try_files $uri $uri/ /api.php?$query_string;
}

location ~ ^/api\.php$ {
    try_files $uri =404;
    fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    fastcgi_index api.php;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root/api.php;
}
```

## Getting Help

If you're still experiencing issues:

1. Check the logs: `docker-compose logs`
2. Test with simple API: `http://localhost/api-simple/health`
3. Verify autoloader: `http://localhost/test-autoloader.php`
4. Check file permissions and structure
5. Ensure all dependencies are installed

## Quick Fix Commands

```bash
# Regenerate autoloader
composer dump-autoload

# Restart Docker services
docker-compose restart

# Rebuild containers
docker-compose down && docker-compose build && docker-compose up -d

# Check everything is running
docker-compose ps
```
