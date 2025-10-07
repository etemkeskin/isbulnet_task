<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends BaseController
{
    public function __construct()
    {
        $this->handleCors();
    }

    /**
     * Get all products with pagination and filters
     * GET /api/products
     */
    public function index()
    {
        try {
            $pagination = $this->getPaginationParams();
            $search = $_GET['search'] ?? '';
            $category_id = $_GET['category_id'] ?? '';
            $min_price = $_GET['min_price'] ?? '';
            $max_price = $_GET['max_price'] ?? '';
            $is_active = $_GET['is_active'] ?? '';
            
            $query = Product::query();
            
            // Apply search filter
            if (!empty($search)) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            }
            
            // Apply category filter
            if (!empty($category_id)) {
                $query->where('category_id', $category_id);
            }
            
            // Apply price filters
            if (!empty($min_price)) {
                $query->where('price', '>=', $min_price);
            }
            if (!empty($max_price)) {
                $query->where('price', '<=', $max_price);
            }
            
            // Apply active filter
            if ($is_active !== '') {
                $query->where('is_active', $is_active === 'true' ? 1 : 0);
            }
            
            // Get total count for pagination
            $total = $query->count();
            
            // Apply pagination and get results
            $products = $query->with('category')
                            ->orderBy('created_at', 'desc')
                            ->limit($pagination['limit'], $pagination['offset'])
                            ->get();
            
            $response = $this->formatPaginationResponse(
                $products, 
                $total, 
                $pagination['page'], 
                $pagination['limit']
            );
            
            $this->success($response, 'Products retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve products: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get a specific product by ID
     * GET /api/products/{id}
     */
    public function show($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            // Load relationships if requested
            if (isset($_GET['with'])) {
                $relations = explode(',', $_GET['with']);
                $product->load($relations);
            }
            
            $this->success($product, 'Product retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve product: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create a new product
     * POST /api/products
     */
    public function store()
    {
        try {
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Validate required fields
            $requiredFields = ['name', 'price'];
            $errors = $this->validateRequired($data, $requiredFields);
            
            if (!empty($errors)) {
                $this->validationError($errors);
            }
            
            // Validate price
            if (!is_numeric($data['price']) || $data['price'] <= 0) {
                $errors['price'] = 'Price must be a positive number';
            }
            
            // Validate category if provided
            if (isset($data['category_id']) && !empty($data['category_id'])) {
                $category = Category::find($data['category_id']);
                if (!$category) {
                    $errors['category_id'] = 'Category not found';
                }
            }
            
            if (!empty($errors)) {
                $this->validationError($errors);
            }
            
            // Set default values
            $data['stock_quantity'] = $data['stock_quantity'] ?? 0;
            $data['is_active'] = $data['is_active'] ?? true;
            
            $product = Product::create($data);
            
            if ($product) {
                $this->created($product, 'Product created successfully');
            } else {
                $this->error('Failed to create product', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to create product: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update an existing product
     * PUT /api/products/{id}
     */
    public function update($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Validate price if provided
            if (isset($data['price'])) {
                if (!is_numeric($data['price']) || $data['price'] <= 0) {
                    $this->validationError(['price' => 'Price must be a positive number']);
                }
            }
            
            // Validate category if provided
            if (isset($data['category_id']) && !empty($data['category_id'])) {
                $category = Category::find($data['category_id']);
                if (!$category) {
                    $this->validationError(['category_id' => 'Category not found']);
                }
            }
            
            $updated = Product::update($id, $data);
            
            if ($updated) {
                $updatedProduct = Product::find($id);
                $this->success($updatedProduct, 'Product updated successfully');
            } else {
                $this->error('Failed to update product', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to update product: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete a product
     * DELETE /api/products/{id}
     */
    public function destroy($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            $deleted = Product::deleteById($id);
            
            if ($deleted) {
                $this->success(null, 'Product deleted successfully');
            } else {
                $this->error('Failed to delete product', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to delete product: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get product's category
     * GET /api/products/{id}/category
     */
    public function category($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            $category = $product->category()->get();
            
            $this->success($category, 'Product category retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve product category: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get product's orders
     * GET /api/products/{id}/orders
     */
    public function orders($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            $pagination = $this->getPaginationParams();
            $status = $_GET['status'] ?? '';
            
            $query = $product->orders();
            
            // Apply status filter
            if (!empty($status)) {
                $query->where('status', $status);
            }
            
            // Get total count for pagination
            $total = $query->count();
            
            // Apply pagination and get results
            $orders = $query->orderBy('created_at', 'desc')
                           ->limit($pagination['limit'], $pagination['offset'])
                           ->get();
            
            $response = $this->formatPaginationResponse(
                $orders, 
                $total, 
                $pagination['page'], 
                $pagination['limit']
            );
            
            $this->success($response, 'Product orders retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve product orders: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update product stock
     * PATCH /api/products/{id}/stock
     */
    public function updateStock($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid product ID', 400);
            }
            
            $product = Product::find($id);
            
            if (!$product) {
                $this->notFound('Product not found');
            }
            
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Validate required fields
            $requiredFields = ['quantity'];
            $errors = $this->validateRequired($data, $requiredFields);
            
            if (!empty($errors)) {
                $this->validationError($errors);
            }
            
            // Validate quantity
            if (!is_numeric($data['quantity']) || $data['quantity'] < 0) {
                $this->validationError(['quantity' => 'Quantity must be a non-negative number']);
            }
            
            $updated = Product::update($id, ['stock_quantity' => $data['quantity']]);
            
            if ($updated) {
                $updatedProduct = Product::find($id);
                $this->success($updatedProduct, 'Product stock updated successfully');
            } else {
                $this->error('Failed to update product stock', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to update product stock: ' . $e->getMessage(), 500);
        }
    }
}
