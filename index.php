<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IsbulNet - API Documentation</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .api-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .endpoint {
            margin: 15px 0;
            padding: 10px;
            background: white;
            border-left: 4px solid #007bff;
            border-radius: 3px;
        }
        .method {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 10px;
        }
        .get { background: #28a745; color: white; }
        .post { background: #007bff; color: white; }
        .put { background: #ffc107; color: black; }
        .patch { background: #17a2b8; color: white; }
        .delete { background: #dc3545; color: white; }
        .path {
            font-family: monospace;
            font-weight: bold;
        }
        .description {
            margin-top: 5px;
            color: #666;
        }
        .example {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-family: monospace;
            font-size: 14px;
            overflow-x: auto;
        }
        .status {
            text-align: center;
            padding: 20px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .status h3 {
            margin: 0;
            color: #155724;
        }
        .test-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .test-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 IsbulNet API</h1>
        
        <div class="status">
            <h3>✅ API is Running!</h3>
            <p>Your API is ready to use. Check the endpoints below.</p>
            <a href="/api/health" class="test-button" target="_blank">Test API Health</a>
        </div>

        <div class="api-section">
            <h2>📋 API Endpoints</h2>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/users</span>
                <div class="description">Get all users with pagination and search</div>
                <div class="example">GET /api/users?page=1&limit=10&search=john&status=active</div>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/users/{id}</span>
                <div class="description">Get a specific user by ID</div>
                <div class="example">GET /api/users/1?with=orders,profile</div>
            </div>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="path">/api/users</span>
                <div class="description">Create a new user</div>
                <div class="example">
POST /api/users
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "age": 25,
    "status": "active"
}</div>
            </div>
            
            <div class="endpoint">
                <span class="method put">PUT</span>
                <span class="path">/api/users/{id}</span>
                <div class="description">Update an existing user</div>
                <div class="example">
PUT /api/users/1
{
    "name": "John Updated",
    "email": "john.updated@example.com",
    "age": 26
}</div>
            </div>
            
            <div class="endpoint">
                <span class="method delete">DELETE</span>
                <span class="path">/api/users/{id}</span>
                <div class="description">Delete a user</div>
                <div class="example">DELETE /api/users/1</div>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/users/{id}/orders</span>
                <div class="description">Get user's orders</div>
                <div class="example">GET /api/users/1/orders?page=1&limit=10&status=completed</div>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/users/{id}/profile</span>
                <div class="description">Get user's profile</div>
                <div class="example">GET /api/users/1/profile</div>
            </div>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="path">/api/users/{id}/profile</span>
                <div class="description">Create or update user profile</div>
                <div class="example">
POST /api/users/1/profile
{
    "bio": "Software developer",
    "phone": "1234567890",
    "address": "123 Main St"
}</div>
            </div>
        </div>

        <div class="api-section">
            <h2>🛍️ Product Endpoints</h2>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/products</span>
                <div class="description">Get all products with filters</div>
                <div class="example">GET /api/products?search=laptop&category_id=1&min_price=500&max_price=1000</div>
            </div>
            
            <div class="endpoint">
                <span class="method get">GET</span>
                <span class="path">/api/products/{id}</span>
                <div class="description">Get a specific product by ID</div>
                <div class="example">GET /api/products/1?with=category,orders</div>
            </div>
            
            <div class="endpoint">
                <span class="method post">POST</span>
                <span class="path">/api/products</span>
                <div class="description">Create a new product</div>
                <div class="example">
POST /api/products
{
    "name": "Laptop",
    "description": "High-performance laptop",
    "price": 999.99,
    "category_id": 1,
    "stock_quantity": 50,
    "is_active": true
}</div>
            </div>
            
            <div class="endpoint">
                <span class="method put">PUT</span>
                <span class="path">/api/products/{id}</span>
                <div class="description">Update an existing product</div>
                <div class="example">
PUT /api/products/1
{
    "name": "Updated Laptop",
    "price": 899.99,
    "stock_quantity": 75
}</div>
            </div>
            
            <div class="endpoint">
                <span class="method delete">DELETE</span>
                <span class="path">/api/products/{id}</span>
                <div class="description">Delete a product</div>
                <div class="example">DELETE /api/products/1</div>
            </div>
            
            <div class="endpoint">
                <span class="method patch">PATCH</span>
                <span class="path">/api/products/{id}/stock</span>
                <div class="description">Update product stock</div>
                <div class="example">
PATCH /api/products/1/stock
{
    "quantity": 100
}</div>
            </div>
        </div>

        <div class="api-section">
            <h2>📊 Response Format</h2>
            <p>All API responses follow this JSON format:</p>
            <div class="example">
{
    "status": 200,
    "success": true,
    "message": "Operation successful",
    "data": {
        // Response data here
    },
    "timestamp": "2024-01-15 10:30:00"
}</div>
        </div>

        <div class="api-section">
            <h2>🔧 Testing the API</h2>
            <p>You can test the API using:</p>
            <ul>
                <li><strong>cURL</strong>: Command line tool</li>
                <li><strong>Postman</strong>: GUI API testing tool</li>
                <li><strong>Insomnia</strong>: API client</li>
                <li><strong>Browser</strong>: For GET requests</li>
            </ul>
            
            <h3>Example cURL Commands:</h3>
            <div class="example">
# Get all users
curl -X GET "http://localhost/api/users"

# Create a user
curl -X POST "http://localhost/api/users" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "age": 25
  }'

# Update a user
curl -X PUT "http://localhost/api/users/1" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Updated",
    "age": 26
  }'

# Delete a user
curl -X DELETE "http://localhost/api/users/1"</div>
        </div>

        <div class="api-section">
            <h2>🗄️ Database Management</h2>
            <p>Access your database through PHPMyAdmin:</p>
            <a href="http://localhost:8080" class="test-button" target="_blank">Open PHPMyAdmin</a>
            <p><strong>Credentials:</strong></p>
            <ul>
                <li>Server: mysql</li>
                <li>Username: root</li>
                <li>Password: rootpassword</li>
            </ul>
        </div>
    </div>
</body>
</html>