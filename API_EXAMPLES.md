# API Usage Examples

This document provides comprehensive examples of how to use the IsbulNet API.

## 🚀 Quick Start

### Prerequisites
- IsbulNet application running (Docker or manual setup)
- API accessible at `http://localhost/api`
- cURL or any HTTP client

## 📋 User API Examples

### 1. Get All Users

**Basic request:**
```bash
curl -X GET "http://localhost/api/users"
```

**With pagination:**
```bash
curl -X GET "http://localhost/api/users?page=1&limit=5"
```

**With search:**
```bash
curl -X GET "http://localhost/api/users?search=john"
```

**With filters:**
```bash
curl -X GET "http://localhost/api/users?status=active&age_min=18"
```

**Combined parameters:**
```bash
curl -X GET "http://localhost/api/users?page=1&limit=10&search=john&status=active"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Users retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "phone": "1234567890",
                "status": "active",
                "age": 25,
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-15 10:30:00"
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 10,
            "total": 3,
            "total_pages": 1,
            "has_next": false,
            "has_prev": false
        }
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 2. Get Specific User

**Basic request:**
```bash
curl -X GET "http://localhost/api/users/1"
```

**With relationships:**
```bash
curl -X GET "http://localhost/api/users/1?with=orders,profile"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "User retrieved successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "1234567890",
        "status": "active",
        "age": 25,
        "orders": [
            {
                "id": 1,
                "user_id": 1,
                "total_amount": "999.99",
                "status": "pending",
                "created_at": "2024-01-15 10:30:00"
            }
        ],
        "profile": {
            "id": 1,
            "user_id": 1,
            "bio": "Software developer",
            "phone": "1234567890",
            "address": "123 Main St"
        },
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 3. Create User

**Basic user creation:**
```bash
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "age": 30,
    "status": "active"
  }'
```

**Complete user creation:**
```bash
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "phone": "0987654321",
    "age": 30,
    "status": "active",
    "password": "securepassword123"
  }'
```

**Response:**
```json
{
    "status": 201,
    "success": true,
    "message": "User created successfully",
    "data": {
        "id": 4,
        "name": "Jane Smith",
        "email": "jane@example.com",
        "phone": "0987654321",
        "status": "active",
        "age": 30,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 4. Update User

**Partial update:**
```bash
curl -X PUT "http://localhost/api/users/1" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Updated",
    "age": 26
  }'
```

**Complete update:**
```bash
curl -X PUT "http://localhost/api/users/1" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Updated",
    "email": "john.updated@example.com",
    "phone": "1111111111",
    "age": 26,
    "status": "active"
  }'
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "User updated successfully",
    "data": {
        "id": 1,
        "name": "John Updated",
        "email": "john.updated@example.com",
        "phone": "1111111111",
        "status": "active",
        "age": 26,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 5. Delete User

```bash
curl -X DELETE "http://localhost/api/users/1"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "User deleted successfully",
    "data": null,
    "timestamp": "2024-01-15 10:30:00"
}
```

### 6. Get User's Orders

```bash
curl -X GET "http://localhost/api/users/1/orders"
```

**With pagination:**
```bash
curl -X GET "http://localhost/api/users/1/orders?page=1&limit=5"
```

**With status filter:**
```bash
curl -X GET "http://localhost/api/users/1/orders?status=completed"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "User orders retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "user_id": 1,
                "total_amount": "999.99",
                "status": "pending",
                "shipping_address": "{\"street\":\"123 Main St\",\"city\":\"Anytown\"}",
                "notes": "Please deliver carefully",
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-15 10:30:00"
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 10,
            "total": 1,
            "total_pages": 1,
            "has_next": false,
            "has_prev": false
        }
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 7. Get User's Profile

```bash
curl -X GET "http://localhost/api/users/1/profile"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "User profile retrieved successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "bio": "Software developer and tech enthusiast",
        "avatar": "avatar.jpg",
        "phone": "1234567890",
        "address": "123 Main Street, City, State",
        "date_of_birth": "1990-01-01",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 8. Create/Update User Profile

```bash
curl -X POST "http://localhost/api/users/1/profile" \
  -H "Content-Type: application/json" \
  -d '{
    "bio": "Senior software developer with 10 years experience",
    "avatar": "profile_pic.jpg",
    "phone": "1234567890",
    "address": "456 Oak Avenue, City, State",
    "date_of_birth": "1985-05-15"
  }'
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Profile created successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "bio": "Senior software developer with 10 years experience",
        "avatar": "profile_pic.jpg",
        "phone": "1234567890",
        "address": "456 Oak Avenue, City, State",
        "date_of_birth": "1985-05-15",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

## 🛍️ Product API Examples

### 1. Get All Products

**Basic request:**
```bash
curl -X GET "http://localhost/api/products"
```

**With search:**
```bash
curl -X GET "http://localhost/api/products?search=laptop"
```

**With category filter:**
```bash
curl -X GET "http://localhost/api/products?category_id=1"
```

**With price range:**
```bash
curl -X GET "http://localhost/api/products?min_price=500&max_price=1000"
```

**With active filter:**
```bash
curl -X GET "http://localhost/api/products?is_active=true"
```

**Combined filters:**
```bash
curl -X GET "http://localhost/api/products?search=laptop&category_id=1&min_price=500&max_price=1000&is_active=true"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Products retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "name": "Laptop",
                "description": "High-performance laptop computer",
                "price": "999.99",
                "category_id": 1,
                "stock_quantity": 50,
                "is_active": true,
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-15 10:30:00"
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 10,
            "total": 4,
            "total_pages": 1,
            "has_next": false,
            "has_prev": false
        }
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 2. Get Specific Product

```bash
curl -X GET "http://localhost/api/products/1"
```

**With relationships:**
```bash
curl -X GET "http://localhost/api/products/1?with=category,orders"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Product retrieved successfully",
    "data": {
        "id": 1,
        "name": "Laptop",
        "description": "High-performance laptop computer",
        "price": "999.99",
        "category_id": 1,
        "stock_quantity": 50,
        "is_active": true,
        "category": {
            "id": 1,
            "name": "Electronics",
            "description": "Electronic devices and accessories",
            "is_active": true
        },
        "orders": [
            {
                "id": 1,
                "user_id": 1,
                "total_amount": "999.99",
                "status": "pending"
            }
        ],
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 3. Create Product

```bash
curl -X POST "http://localhost/api/products" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Gaming Mouse",
    "description": "High-precision gaming mouse with RGB lighting",
    "price": 79.99,
    "category_id": 1,
    "stock_quantity": 100,
    "is_active": true
  }'
```

**Response:**
```json
{
    "status": 201,
    "success": true,
    "message": "Product created successfully",
    "data": {
        "id": 5,
        "name": "Gaming Mouse",
        "description": "High-precision gaming mouse with RGB lighting",
        "price": "79.99",
        "category_id": 1,
        "stock_quantity": 100,
        "is_active": true,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 4. Update Product

```bash
curl -X PUT "http://localhost/api/products/1" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Laptop",
    "price": 899.99,
    "stock_quantity": 75,
    "is_active": true
  }'
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Product updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Laptop",
        "description": "High-performance laptop computer",
        "price": "899.99",
        "category_id": 1,
        "stock_quantity": 75,
        "is_active": true,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 5. Delete Product

```bash
curl -X DELETE "http://localhost/api/products/1"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Product deleted successfully",
    "data": null,
    "timestamp": "2024-01-15 10:30:00"
}
```

### 6. Update Product Stock

```bash
curl -X PATCH "http://localhost/api/products/1/stock" \
  -H "Content-Type: application/json" \
  -d '{
    "quantity": 100
  }'
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Product stock updated successfully",
    "data": {
        "id": 1,
        "name": "Laptop",
        "description": "High-performance laptop computer",
        "price": "999.99",
        "category_id": 1,
        "stock_quantity": 100,
        "is_active": true,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 7. Get Product's Orders

```bash
curl -X GET "http://localhost/api/products/1/orders"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "Product orders retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "user_id": 1,
                "total_amount": "999.99",
                "status": "pending",
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-15 10:30:00"
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 10,
            "total": 1,
            "total_pages": 1,
            "has_next": false,
            "has_prev": false
        }
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

## 🔧 Health Check

### API Health Check

```bash
curl -X GET "http://localhost/api/health"
```

**Response:**
```json
{
    "status": 200,
    "success": true,
    "message": "API is running",
    "data": {
        "version": "1.0.0",
        "timestamp": "2024-01-15 10:30:00",
        "server": "localhost"
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

## ❌ Error Examples

### 1. Validation Error

**Request with missing required field:**
```bash
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe"
  }'
```

**Response:**
```json
{
    "status": 422,
    "success": false,
    "message": "Validation failed",
    "data": {
        "errors": {
            "email": "The email field is required."
        }
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 2. Not Found Error

**Request for non-existent resource:**
```bash
curl -X GET "http://localhost/api/users/999"
```

**Response:**
```json
{
    "status": 404,
    "success": false,
    "message": "User not found",
    "data": null,
    "timestamp": "2024-01-15 10:30:00"
}
```

### 3. Invalid JSON Error

**Request with invalid JSON:**
```bash
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com"
  }'  # Missing closing brace
```

**Response:**
```json
{
    "status": 400,
    "success": false,
    "message": "Invalid JSON format",
    "data": null,
    "timestamp": "2024-01-15 10:30:00"
}
```

## 🧪 Testing with Different Tools

### 1. Using Postman

1. Import the API endpoints
2. Set base URL to `http://localhost/api`
3. Set Content-Type header to `application/json`
4. Use the JSON payloads from examples above

### 2. Using Insomnia

1. Create new request
2. Set method (GET, POST, PUT, DELETE)
3. Set URL to `http://localhost/api/endpoint`
4. Add JSON body for POST/PUT requests

### 3. Using JavaScript/Fetch

```javascript
// Get all users
fetch('http://localhost/api/users')
  .then(response => response.json())
  .then(data => console.log(data));

// Create a user
fetch('http://localhost/api/users', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    name: 'John Doe',
    email: 'john@example.com',
    age: 25
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

### 4. Using Python/Requests

```python
import requests

# Get all users
response = requests.get('http://localhost/api/users')
print(response.json())

# Create a user
data = {
    'name': 'John Doe',
    'email': 'john@example.com',
    'age': 25
}
response = requests.post('http://localhost/api/users', json=data)
print(response.json())
```

## 🔍 Advanced Usage

### 1. Batch Operations

**Get multiple users by IDs:**
```bash
curl -X GET "http://localhost/api/users?id[]=1&id[]=2&id[]=3"
```

### 2. Sorting

**Sort users by name:**
```bash
curl -X GET "http://localhost/api/users?sort=name&order=asc"
```

### 3. Complex Filtering

**Advanced product search:**
```bash
curl -X GET "http://localhost/api/products?search=laptop&category_id=1&min_price=500&max_price=1000&is_active=true&sort=price&order=asc"
```

### 4. Relationship Loading

**Load multiple relationships:**
```bash
curl -X GET "http://localhost/api/users/1?with=orders,profile,posts"
```

## 📊 Performance Tips

1. **Use pagination** for large datasets
2. **Load relationships** only when needed
3. **Use filters** to reduce data transfer
4. **Cache responses** when appropriate
5. **Use specific field selection** for large objects

## 🛡️ Security Considerations

1. **Always validate input** on the client side
2. **Use HTTPS** in production
3. **Implement rate limiting** for public APIs
4. **Sanitize user input** before processing
5. **Use proper authentication** and authorization

---

For more information, see the main [README.md](README.md) file.
