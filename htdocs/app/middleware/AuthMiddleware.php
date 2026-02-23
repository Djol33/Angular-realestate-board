<?php

require_once __DIR__ . '/../services/JWTService.php';

class AuthMiddleware {
    private $jwtService;
    
    public function __construct() {
        $this->jwtService = new JWTService();
    }
    

    public function authenticate() {
        $user = $this->jwtService->getCurrentUser();
        
        if (!$user) {
            $this->sendUnauthorizedResponse();
            return false;
        }
        
        return $user;
    }
    

    public function requireRole($requiredRole) {
        $user = $this->authenticate();
        
        if (!$user) {
            return false;
        }
        
        if (!isset($user['role']) || $user['role'] != $requiredRole) {
            $this->sendForbiddenResponse();
            return false;
        }
        
        return $user;
    }
    

    public function requireAdmin() {
        return $this->requireRole(2);
    }
    

    public function optionalAuth() {
        return $this->jwtService->getCurrentUser();
    }
    

    private function sendUnauthorizedResponse() {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized. Valid token required.',
            'error' => 'UNAUTHORIZED'
        ]);
        exit();
    }
    

    private function sendForbiddenResponse() {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Forbidden. Insufficient permissions.',
            'error' => 'FORBIDDEN'
        ]);
        exit();
    }
}
