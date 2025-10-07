<?php

require_once __DIR__ . '/../Model.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/OrderItem.php';
require_once __DIR__ . '/../Models/UserProfile.php';
require_once __DIR__ . '/../Models/Post.php';
require_once __DIR__ . '/../Models/Comment.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/QueryBuilder.php';

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\UserProfile;
use App\Models\Post;
use App\Models\Comment;

echo "=== Relationship Examples ===\n\n";

// Example 1: belongsTo Relationship
echo "1. belongsTo Relationship:\n";

// Create a category first
$category = Category::create([
    'name' => 'Electronics',
    'description' => 'Electronic devices and accessories',
    'is_active' => true
]);

// Create a product that belongs to the category
$product = Product::create([
    'name' => 'Laptop',
    'description' => 'High-performance laptop',
    'price' => 999.99,
    'category_id' => $category->id,
    'stock_quantity' => 50,
    'is_active' => true
]);

// Access the category through the product
$productCategory = $product->category();
echo "Product category: " . $productCategory->get()->name . "\n";

echo "\n2. hasMany Relationship:\n";

// Create a user
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '1234567890',
    'status' => 'active',
    'age' => 25,
    'password' => 'hashed_password'
]);

// Create orders for the user
$order1 = Order::create([
    'user_id' => $user->id,
    'total_amount' => 999.99,
    'status' => 'pending',
    'shipping_address' => json_encode(['street' => '123 Main St', 'city' => 'Anytown']),
    'notes' => 'Please deliver carefully'
]);

$order2 = Order::create([
    'user_id' => $user->id,
    'total_amount' => 199.99,
    'status' => 'completed',
    'shipping_address' => json_encode(['street' => '456 Oak Ave', 'city' => 'Somewhere']),
    'notes' => 'Delivered successfully'
]);

// Access orders through the user
$userOrders = $user->orders()->get();
echo "User has " . count($userOrders) . " orders\n";

foreach ($userOrders as $order) {
    echo "- Order ID: " . $order->id . ", Status: " . $order->status . ", Amount: $" . $order->total_amount . "\n";
}

echo "\n3. hasOne Relationship:\n";

// Create a user profile
$profile = UserProfile::create([
    'user_id' => $user->id,
    'bio' => 'Software developer and tech enthusiast',
    'avatar' => 'avatar.jpg',
    'phone' => '1234567890',
    'address' => '123 Main Street, City, State',
    'date_of_birth' => '1990-01-01'
]);

// Access profile through the user
$userProfile = $user->profile()->get();
if ($userProfile) {
    echo "User profile bio: " . $userProfile->bio . "\n";
    echo "User profile phone: " . $userProfile->phone . "\n";
}

echo "\n4. belongsToMany Relationship:\n";

// Create order items (pivot table entries)
$orderItem1 = OrderItem::create([
    'order_id' => $order1->id,
    'product_id' => $product->id,
    'quantity' => 1,
    'price' => 999.99
]);

$orderItem2 = OrderItem::create([
    'order_id' => $order2->id,
    'product_id' => $product->id,
    'quantity' => 2,
    'price' => 99.99
]);

// Access products through order (many-to-many)
$orderProducts = $order1->products()->get();
echo "Order " . $order1->id . " has " . count($orderProducts) . " products\n";

foreach ($orderProducts as $product) {
    echo "- Product: " . $product->name . ", Price: $" . $product->price . "\n";
}

// Access orders through product (many-to-many)
$productOrders = $product->orders()->get();
echo "Product '" . $product->name . "' is in " . count($productOrders) . " orders\n";

echo "\n5. Eager Loading with with():\n";

// Load users with their orders and profiles
$usersWithRelations = User::with(['orders', 'profile'])->get();
echo "Loaded " . count($usersWithRelations) . " users with relationships\n";

foreach ($usersWithRelations as $user) {
    echo "User: " . $user->name . "\n";
    if ($user->relationLoaded('orders')) {
        echo "  Orders: " . count($user->getRelation('orders')) . "\n";
    }
    if ($user->relationLoaded('profile') && $user->getRelation('profile')) {
        echo "  Profile: " . $user->getRelation('profile')->bio . "\n";
    }
}

echo "\n6. Nested Eager Loading:\n";

// Load orders with their users and products
$ordersWithRelations = Order::with(['user', 'products'])->get();
echo "Loaded " . count($ordersWithRelations) . " orders with relationships\n";

foreach ($ordersWithRelations as $order) {
    echo "Order ID: " . $order->id . "\n";
    if ($order->relationLoaded('user') && $order->getRelation('user')) {
        echo "  User: " . $order->getRelation('user')->name . "\n";
    }
    if ($order->relationLoaded('products')) {
        echo "  Products: " . count($order->getRelation('products')) . "\n";
    }
}

echo "\n7. Relationship Querying:\n";

// Query users who have orders
$usersWithOrders = User::whereHas('orders')->get();
echo "Users with orders: " . count($usersWithOrders) . "\n";

// Query products with their categories
$productsWithCategories = Product::with('category')->get();
echo "Products with categories: " . count($productsWithCategories) . "\n";

foreach ($productsWithCategories as $product) {
    echo "- " . $product->name . " (Category: " . ($product->getRelation('category') ? $product->getRelation('category')->name : 'None') . ")\n";
}

echo "\n8. Creating Related Models:\n";

// Create a new order through the user relationship
$newOrder = $user->orders()->create([
    'total_amount' => 299.99,
    'status' => 'pending',
    'shipping_address' => json_encode(['street' => '789 Pine St', 'city' => 'Nowhere']),
    'notes' => 'Created through relationship'
]);

echo "Created new order through user relationship: " . $newOrder->id . "\n";

// Create a new product through the category relationship
$newProduct = $category->products()->create([
    'name' => 'Smartphone',
    'description' => 'Latest smartphone model',
    'price' => 699.99,
    'stock_quantity' => 100,
    'is_active' => true
]);

echo "Created new product through category relationship: " . $newProduct->id . "\n";

echo "\n9. Many-to-Many Operations:\n";

// Attach products to order
$attached = $order1->products()->attach([$newProduct->id]);
echo "Attached products to order\n";

// Check if product is attached
$hasProduct = $order1->products()->has($newProduct->id);
echo "Order has new product: " . ($hasProduct ? 'Yes' : 'No') . "\n";

// Sync products (replace all)
$synced = $order1->products()->sync([$product->id, $newProduct->id]);
echo "Synced products to order\n";

// Detach specific product
$detached = $order1->products()->detach($newProduct->id);
echo "Detached product from order: " . $detached . " rows affected\n";

echo "\n10. Complex Relationship Queries:\n";

// Get users with their orders and order products
$complexQuery = User::with(['orders.products', 'profile'])->where('status', 'active')->get();
echo "Complex query loaded " . count($complexQuery) . " active users\n";

foreach ($complexQuery as $user) {
    echo "User: " . $user->name . "\n";
    if ($user->relationLoaded('orders')) {
        $orders = $user->getRelation('orders');
        foreach ($orders as $order) {
            echo "  Order: " . $order->id . " (Status: " . $order->status . ")\n";
            if ($order->relationLoaded('products')) {
                $products = $order->getRelation('products');
                foreach ($products as $product) {
                    echo "    Product: " . $product->name . "\n";
                }
            }
        }
    }
}

echo "\n11. Post and Comment Relationships:\n";

// Create a post
$post = Post::create([
    'user_id' => $user->id,
    'title' => 'My First Post',
    'content' => 'This is the content of my first post.',
    'status' => 'published',
    'published_at' => date('Y-m-d H:i:s')
]);

// Create comments
$comment1 = Comment::create([
    'post_id' => $post->id,
    'user_id' => $user->id,
    'content' => 'Great post!'
]);

$comment2 = Comment::create([
    'post_id' => $post->id,
    'user_id' => $user->id,
    'content' => 'Thanks for sharing!'
]);

// Load post with comments and users
$postWithComments = Post::with(['comments.user', 'user'])->find($post->id);
echo "Post: " . $postWithComments->title . "\n";
echo "Author: " . $postWithComments->getRelation('user')->name . "\n";
echo "Comments: " . count($postWithComments->getRelation('comments')) . "\n";

foreach ($postWithComments->getRelation('comments') as $comment) {
    echo "  - " . $comment->content . " (by " . $comment->getRelation('user')->name . ")\n";
}

echo "\n=== All relationship examples completed! ===\n";
