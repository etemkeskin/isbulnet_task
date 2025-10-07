<?php

namespace App\Controllers;

class BaseController
{
    /**
     * Send JSON response
     */
    protected function jsonResponse($data = null, $status = 200, $message = 'Success')
    {
        http_response_code($status);
        
        $response = [
            'status' => $status,
            'success' => $status >= 200 && $status < 300,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        header('Content-Type: application/json');
        echo json_encode($response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Send success response
     */
    protected function success($data = null, $message = 'Operation successful')
    {
        $this->jsonResponse($data, 200, $message);
    }

    /**
     * Send created response
     */
    protected function created($data = null, $message = 'Resource created successfully')
    {
        $this->jsonResponse($data, 201, $message);
    }

    /**
     * Send error response
     */
    protected function error($message = 'An error occurred', $status = 400, $errors = [])
    {
        $this->jsonResponse(['errors' => $errors], $status, $message);
    }

    /**
     * Send not found response
     */
    protected function notFound($message = 'Resource not found')
    {
        $this->jsonResponse(null, 404, $message);
    }

    /**
     * Send validation error response
     */
    protected function validationError($errors = [], $message = 'Validation failed')
    {
        $this->jsonResponse(['errors' => $errors], 422, $message);
    }

    /**
     * Get JSON input from request body
     */
    protected function getJsonInput()
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('Invalid JSON format', 400);
        }
        
        return $data;
    }

    /**
     * Validate required fields
     */
    protected function validateRequired($data, $requiredFields)
    {
        $errors = [];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $errors[$field] = "The {$field} field is required.";
            }
        }
        
        return $errors;
    }

    /**
     * Sanitize input data
     */
    protected function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Handle CORS headers
     */
    protected function handleCors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }

    /**
     * Get pagination parameters
     */
    protected function getPaginationParams()
    {
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, intval($_GET['limit']))) : 10;
        $offset = ($page - 1) * $limit;
        
        return [
            'page' => $page,
            'limit' => $limit,
            'offset' => $offset
        ];
    }

    /**
     * Format pagination response
     */
    protected function formatPaginationResponse($data, $total, $page, $limit)
    {
        $totalPages = ceil($total / $limit);
        
        return [
            'items' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ]
        ];
    }
}
