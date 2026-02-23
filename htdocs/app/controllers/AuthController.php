<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/JWTService.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthController extends BaseController {
    private $userModel;
    private $jwtService;
    private $authMiddleware;
    
    public function __construct() {
        $this->userModel = new User();
        $this->jwtService = new JWTService();
        $this->authMiddleware = new AuthMiddleware();
    }
    
    public function register() {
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
            
             $tokenPayload = [
                'user_id' => $user['user_id'],
                'email' => $user['email'],
                'f_name' => $user['f_name'],
                'l_name' => $user['l_name'],
                'role' => $user['role']
            ];
            
            $token = $this->jwtService->generateToken($tokenPayload);
            
            $responseData = [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ];
            
            $this->successResponse('User registered successfully', $responseData, 201);
        } else {
            $this->errorResponse('Registration failed. Email may already exist.', 400);
        }
    }
    
    public function login() {
         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
        }
        
         $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
         $input = $this->sanitizeInput($input);
        
         $requiredFields = ['email', 'password'];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
         if (!$this->validateEmail($input['email'])) {
            $this->errorResponse('Invalid email format', 400);
        }
        
         $user = $this->userModel->authenticate($input['email'], $input['password']);
        
        if ($user) {
             $tokenPayload = [
                'user_id' => $user['user_id'],
                'email' => $user['email'],
                'f_name' => $user['f_name'],
                'l_name' => $user['l_name'],
                'role' => $user['role']
            ];
            
            $token = $this->jwtService->generateToken($tokenPayload);
            
            $responseData = [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ];
            $_SESSION["user_id"] = $user["user_id"];
            $this->successResponse('Login successful', $responseData);
        } else {
            $this->errorResponse('Invalid email or password', 401);
        }
    }
    
    public function profile() {
         $user = $this->authMiddleware->authenticate();
        
        if (!$user) {
            return;
        }
        
        $userData = $this->userModel->find($user['user_id']);
        
        if ($userData) {
            unset($userData['password']);
            $this->successResponse('User profile retrieved', ['user' => $userData]);
        } else {
            $this->errorResponse('User not found', 404);
        }
    }
    
    public function updateProfile() {
         if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
         $user = $this->authMiddleware->authenticate();
        
        if (!$user) {
            return;
        }
        
         $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        

        $input = $this->sanitizeInput($input);
        

        if (isset($input['password'])) {
            unset($input['password']);
        }
        
         $success = $this->userModel->updateUser($user['user_id'], $input);
        
        if ($success) {
            $userData = $this->userModel->find($user['user_id']);
            unset($userData['password']);
            $this->successResponse('Profile updated successfully', ['user' => $userData]);
        } else {
            $this->errorResponse('Failed to update profile', 400);
        }
    }
    
    public function refreshToken() {
         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $token = $this->jwtService->extractTokenFromHeader();
        
        if (!$token) {
            $this->errorResponse('Authorization token required', 401);
        }
        
        $newToken = $this->jwtService->refreshToken($token);
        
        if ($newToken) {
            $this->successResponse('Token refreshed successfully', [
                'token' => $newToken,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ]);
        } else {
            $this->errorResponse('Invalid or expired token', 401);
        }
    }
}
