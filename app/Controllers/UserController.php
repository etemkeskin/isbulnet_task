<?php

namespace App\Controllers;

use App\Models\User;

class UserController extends BaseController
{
    public function __construct()
    {
        $this->handleCors();
    }

    /**
     * Get all users with pagination
     * GET /api/users
     */
    public function index()
    {
        try {
            $pagination = $this->getPaginationParams();
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';
            
            $query = User::query();
            
            // Apply search filter
            if (!empty($search)) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            }
            
            // Apply status filter
            if (!empty($status)) {
                $query->where('status', $status);
            }
            
            // Get total count for pagination
            $total = $query->count();
            
            // Apply pagination and get results
            $users = $query->orderBy('created_at', 'desc')
                          ->limit($pagination['limit'], $pagination['offset'])
                          ->get();
            
            $response = $this->formatPaginationResponse(
                $users, 
                $total, 
                $pagination['page'], 
                $pagination['limit']
            );
            
            $this->success($response, 'Users retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve users: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get a specific user by ID
     * GET /api/users/{id}
     */
    public function show($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            // Load relationships if requested
            if (isset($_GET['with'])) {
                $relations = explode(',', $_GET['with']);
                $user->load($relations);
            }
            
            $this->success($user, 'User retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create a new user
     * POST /api/users
     */
    public function store()
    {
        try {
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Validate required fields
            $requiredFields = ['name', 'email'];
            $errors = $this->validateRequired($data, $requiredFields);
            
            if (!empty($errors)) {
                $this->validationError($errors);
            }
            
            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            }
            
            // Check if email already exists
            $existingUser = User::where('email', $data['email'])->first();
            if ($existingUser) {
                $errors['email'] = 'Email already exists';
            }
            
            if (!empty($errors)) {
                $this->validationError($errors);
            }
            
            // Hash password if provided
            if (isset($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            
            // Set default values
            $data['status'] = $data['status'] ?? 'active';
            
            $user = User::create($data);
            
            if ($user) {
                $this->created($user, 'User created successfully');
            } else {
                $this->error('Failed to create user', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to create user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update an existing user
     * PUT /api/users/{id}
     */
    public function update($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Validate email format if provided
            if (isset($data['email'])) {
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $this->validationError(['email' => 'Invalid email format']);
                }
                
                // Check if email already exists for another user
                $existingUser = User::where('email', $data['email'])->where('id', '!=', $id)->first();
                if ($existingUser) {
                    $this->validationError(['email' => 'Email already exists']);
                }
            }
            
            // Hash password if provided
            if (isset($data['password']) && !empty($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            } else {
                // Remove password from update if empty
                unset($data['password']);
            }
            
            $updated = User::update($id, $data);
            
            if ($updated) {
                $updatedUser = User::find($id);
                $this->success($updatedUser, 'User updated successfully');
            } else {
                $this->error('Failed to update user', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to update user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete a user
     * DELETE /api/users/{id}
     */
    public function destroy($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            $deleted = User::deleteById($id);
            
            if ($deleted) {
                $this->success(null, 'User deleted successfully');
            } else {
                $this->error('Failed to delete user', 500);
            }
            
        } catch (\Exception $e) {
            $this->error('Failed to delete user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get user's orders
     * GET /api/users/{id}/orders
     */
    public function orders($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            $pagination = $this->getPaginationParams();
            $status = $_GET['status'] ?? '';
            
            $query = $user->orders();
            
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
            
            $this->success($response, 'User orders retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve user orders: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get user's profile
     * GET /api/users/{id}/profile
     */
    public function profile($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            $profile = $user->profile()->get();
            
            $this->success($profile, 'User profile retrieved successfully');
            
        } catch (\Exception $e) {
            $this->error('Failed to retrieve user profile: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create or update user profile
     * POST /api/users/{id}/profile
     */
    public function updateProfile($id)
    {
        try {
            if (!is_numeric($id) || $id <= 0) {
                $this->error('Invalid user ID', 400);
            }
            
            $user = User::find($id);
            
            if (!$user) {
                $this->notFound('User not found');
            }
            
            $data = $this->getJsonInput();
            $data = $this->sanitizeInput($data);
            
            // Check if profile exists
            $existingProfile = $user->profile()->get();
            
            if ($existingProfile) {
                // Update existing profile
                $updated = $user->profile()->update($data);
                $profile = $user->profile()->get();
                $message = 'Profile updated successfully';
            } else {
                // Create new profile
                $data['user_id'] = $id;
                $profile = $user->profile()->create($data);
                $message = 'Profile created successfully';
            }
            
            $this->success($profile, $message);
            
        } catch (\Exception $e) {
            $this->error('Failed to update profile: ' . $e->getMessage(), 500);
        }
    }
}
