<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/QueryBuilder.php';
require_once __DIR__ . '/../config/Model.php';
require_once __DIR__ . '/../Models/User.php';

use App\Config\Database;
use App\Config\QueryBuilder;
use App\Models\User;

// Example 1: Basic CRUD operations using Model
echo "=== Basic CRUD Operations ===\n";

// Create a new user
$user = User::create([
    'name' => 'Ali',
    'email' => 'ali@example.com',
    'phone' => '1234567890',
    'status' => 'active',
    'age' => 25
]);
echo "Created user: " . json_encode($user) . "\n";

// Find a user by ID
$foundUser = User::find(1);
echo "Found user: " . json_encode($foundUser) . "\n";

// Update a user
$updated = User::update(1, ['name' => 'Veli']);
echo "Updated rows: " . $updated . "\n";

// Delete a user
$deleted = User::deleteById(1);
echo "Deleted rows: " . $deleted . "\n";

echo "\n=== Fluent Query Builder ===\n";

// Example 2: Fluent Query Builder
$users = User::where('status', 'active')
             ->where('age', '>', 18)
             ->orderBy('created_at', 'desc')
             ->limit(10)
             ->get();
echo "Active users over 18: " . json_encode($users) . "\n";

// Example 3: More complex queries
$gmailUsers = User::where('email', 'like', '%gmail.com')->get();
echo "Gmail users: " . json_encode($gmailUsers) . "\n";

// Example 4: Using QueryBuilder directly
$queryBuilder = new QueryBuilder('users');
$results = $queryBuilder->select(['name', 'email'])
                       ->where('status', 'active')
                       ->whereIn('age', [18, 19, 20, 21])
                       ->orderBy('name', 'ASC')
                       ->limit(5)
                       ->get();
echo "QueryBuilder results: " . json_encode($results) . "\n";

// Example 5: Advanced queries
$advancedQuery = User::join('orders', 'users.id', 'orders.user_id')
                    ->select(['users.name', 'users.email', 'orders.total'])
                    ->where('orders.status', 'completed')
                    ->whereBetween('orders.created_at', ['2024-01-01', '2024-12-31'])
                    ->groupBy('users.id')
                    ->having('orders.total', '>', 100)
                    ->orderBy('orders.total', 'DESC')
                    ->limit(10)
                    ->get();
echo "Advanced query results: " . json_encode($advancedQuery) . "\n";

// Example 6: Model instance operations
$user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
$user->phone = '9876543210';
$user->status = 'inactive';
$saved = $user->save();
echo "Saved user: " . ($saved ? 'Yes' : 'No') . "\n";

if ($saved) {
    echo "User ID: " . $user->id . "\n";
    echo "User attributes: " . json_encode($user->toArray()) . "\n";
}

// Example 7: Count and other aggregate functions
$activeUserCount = User::where('status', 'active')->count();
echo "Active users count: " . $activeUserCount . "\n";

// Example 8: First and last operations
$firstUser = User::orderBy('created_at', 'ASC')->first();
$lastUser = User::orderBy('created_at', 'DESC')->first();
echo "First user: " . json_encode($firstUser) . "\n";
echo "Last user: " . json_encode($lastUser) . "\n";

echo "\n=== Query Debugging ===\n";

// Example 9: Debug SQL queries
$debugQuery = User::where('status', 'active')->where('age', '>', 18);
echo "Generated SQL: " . $debugQuery->toSql() . "\n";

echo "\n=== All examples completed! ===\n";
