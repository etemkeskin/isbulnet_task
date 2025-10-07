<?php

require_once __DIR__ . '/../Model.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/QueryBuilder.php';

use App\Models\User;
use App\Models\Product;
use App\Models\Order;

echo "=== Base Model Class Examples ===\n\n";

// Example 1: Basic CRUD Operations
echo "1. Basic CRUD Operations:\n";

// Create a new user
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '1234567890',
    'status' => 'active',
    'age' => 25,
    'password' => 'hashed_password'
]);
echo "Created user ID: " . $user->id . "\n";

// Find a user by ID
$foundUser = User::find($user->id);
echo "Found user: " . $foundUser->name . " (" . $foundUser->email . ")\n";

// Update a user
$updated = User::update($user->id, ['name' => 'John Updated', 'age' => 26]);
echo "Updated user: " . ($updated ? 'Success' : 'Failed') . "\n";

// Get all users
$allUsers = User::all();
echo "Total users: " . count($allUsers) . "\n";

echo "\n2. Model Instance Operations:\n";

// Create model instance
$newUser = new User([
    'name' => 'Jane Doe',
    'email' => 'jane@example.com',
    'age' => 30
]);

// Set additional attributes
$newUser->phone = '9876543210';
$newUser->status = 'active';

// Save to database
$saved = $newUser->save();
echo "Saved new user: " . ($saved ? 'Success' : 'Failed') . "\n";
if ($saved) {
    echo "New user ID: " . $newUser->id . "\n";
}

echo "\n3. Fluent Query Builder:\n";

// Complex queries using fluent interface
$activeUsers = User::where('status', 'active')
                   ->where('age', '>', 18)
                   ->orderBy('created_at', 'desc')
                   ->limit(5)
                   ->get();
echo "Active users over 18: " . count($activeUsers) . "\n";

// Email queries
$gmailUsers = User::where('email', 'like', '%gmail.com')->get();
echo "Gmail users: " . count($gmailUsers) . "\n";

// Age range queries
$youngUsers = User::whereBetween('age', [18, 25])->get();
echo "Users aged 18-25: " . count($youngUsers) . "\n";

echo "\n4. Model Attributes and Casting:\n";

// Access attributes
$user = User::first();
if ($user) {
    echo "User name: " . $user->name . "\n";
    echo "User age (cast to int): " . $user->age . " (type: " . gettype($user->age) . ")\n";
    echo "User status: " . $user->status . "\n";
    
    // Convert to array (hidden attributes removed)
    $userArray = $user->toArray();
    echo "User array keys: " . implode(', ', array_keys($userArray)) . "\n";
    
    // Convert to JSON
    $userJson = $user->toJson();
    echo "User JSON length: " . strlen($userJson) . "\n";
}

echo "\n5. Product Model Examples:\n";

// Create products
$product1 = Product::create([
    'name' => 'Laptop',
    'description' => 'High-performance laptop',
    'price' => 999.99,
    'category_id' => 1,
    'stock_quantity' => 50,
    'is_active' => true
]);

$product2 = Product::create([
    'name' => 'Mouse',
    'description' => 'Wireless mouse',
    'price' => 29.99,
    'category_id' => 2,
    'stock_quantity' => 100,
    'is_active' => true
]);

echo "Created products: " . $product1->id . " and " . $product2->id . "\n";

// Query active products
$activeProducts = Product::where('is_active', true)->get();
echo "Active products: " . count($activeProducts) . "\n";

// Query products in stock
$inStockProducts = Product::where('stock_quantity', '>', 0)->get();
echo "Products in stock: " . count($inStockProducts) . "\n";

echo "\n6. Order Model Examples:\n";

// Create an order
$order = Order::create([
    'user_id' => $user->id,
    'total_amount' => 1029.98,
    'status' => 'pending',
    'shipping_address' => json_encode([
        'street' => '123 Main St',
        'city' => 'Anytown',
        'zip' => '12345'
    ]),
    'notes' => 'Please deliver after 5 PM'
]);

echo "Created order ID: " . $order->id . "\n";

// Query orders by status
$pendingOrders = Order::where('status', 'pending')->get();
echo "Pending orders: " . count($pendingOrders) . "\n";

// Query orders by user
$userOrders = Order::byUser($user->id)->get();
echo "Orders for user " . $user->id . ": " . count($userOrders) . "\n";

echo "\n7. Advanced Query Examples:\n";

// Complex joins (if you have relationships)
// $ordersWithUsers = Order::join('users', 'orders.user_id', 'users.id')
//                        ->select(['orders.*', 'users.name as user_name'])
//                        ->get();

// Aggregation
$totalUsers = User::count();
echo "Total users in database: " . $totalUsers . "\n";

$avgAge = User::where('age', '>', 0)->get();
if (count($avgAge) > 0) {
    $totalAge = array_sum(array_column($avgAge, 'age'));
    $averageAge = $totalAge / count($avgAge);
    echo "Average user age: " . round($averageAge, 2) . "\n";
}

echo "\n8. Error Handling Examples:\n";

// Try to find non-existent user
$nonExistentUser = User::find(99999);
echo "Non-existent user result: " . ($nonExistentUser ? 'Found' : 'Not found') . "\n";

// Try to find or fail
try {
    $user = User::findOrFail(99999);
} catch (Exception $e) {
    echo "Exception caught: " . $e->getMessage() . "\n";
}

echo "\n9. Model State Management:\n";

// Check if model exists in database
$user = User::first();
if ($user) {
    echo "User exists in DB: " . ($user->exists ? 'Yes' : 'No') . "\n";
    
    // Check for dirty attributes
    $user->name = 'Modified Name';
    $dirty = $user->getDirty();
    echo "Dirty attributes: " . implode(', ', array_keys($dirty)) . "\n";
    
    // Save changes
    $user->save();
    echo "Saved changes: Success\n";
}

echo "\n=== All examples completed! ===\n";
