<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class UserController extends BaseController {
    private $userModel;
    private $authMiddleware;
    
    public function __construct() {
        $this->userModel = new User();
        $this->authMiddleware = new AuthMiddleware();
    }
    

    public function index() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }

        $currentUser = $this->authMiddleware->authenticate();
        if (!$currentUser) {
            return;
        }
    }
    
     public function show() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        

        $currentUser = $this->authMiddleware->authenticate();
        if (!$currentUser) {
            return;
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
         if ($currentUser['user_id'] != $id && $currentUser['role'] != 2) {
            $this->errorResponse('Access denied', 403);
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->errorResponse('User not found', 404);
        }
        
         unset($user['password']);
        
        $this->successResponse('User retrieved successfully', $user);
    }
    
     public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
        $requiredFields = ['f_name', 'l_name', 'email', 'password'];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
         if (!$this->validateEmail($input['email'])) {
            $this->errorResponse('Invalid email format', 400);
        }
        
         if (strlen($input['password']) < 6) {
            $this->errorResponse('Password must be at least 6 characters long', 400);
        }
        
        $userId = $this->userModel->createUser($input);
        
        if ($userId) {
            $user = $this->userModel->getUserByEmail($input['email']);
            $this->successResponse('User created successfully', $user, 201);
        } else {
            $this->errorResponse('Failed to create user. Email may already exist.', 400);
        }
    }
    
     public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
         if (isset($input['password'])) {
            unset($input['password']);
        }
        
        $success = $this->userModel->updateUser($id, $input);
        
        if ($success) {
            $user = $this->userModel->find($id);
            unset($user['password']);
            $this->successResponse('User updated successfully', $user);
        } else {
            $this->errorResponse('Failed to update user', 400);
        }
    }
    

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
        $success = $this->userModel->delete($id);
        
        if ($success) {
            $this->successResponse('User deleted successfully');
        } else {
            $this->errorResponse('Failed to delete user', 400);
        }
    }
    
     public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
        if (!isset($input['new_password']) || empty($input['new_password'])) {
            $this->errorResponse('New password is required', 400);
        }
        
        if (strlen($input['new_password']) < 6) {
            $this->errorResponse('Password must be at least 6 characters long', 400);
        }
        
        $success = $this->userModel->changePassword($id, $input['new_password']);
        
        if ($success) {
            $this->successResponse('Password changed successfully');
        } else {
            $this->errorResponse('Failed to change password', 400);
        }
    }
    
     public function activate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
        $success = $this->userModel->update($id, ['is_active' => 1]);
        
        if ($success) {
            $this->successResponse('User activated successfully');
        } else {
            $this->errorResponse('Failed to activate user', 400);
        }
    }
    
     public function deactivate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('User ID is required', 400);
        }
        
        $success = $this->userModel->update($id, ['is_active' => 0]);
        
        if ($success) {
            $this->successResponse('User deactivated successfully');
        } else {
            $this->errorResponse('Failed to deactivate user', 400);
        }
    }
    
    private function getRouteParam($param) {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        
        $routes = [
            'id' => 1
        ];
        
        $index = $routes[$param] ?? null;
        return $index ? ($pathParts[$index] ?? null) : null;
    }
}
