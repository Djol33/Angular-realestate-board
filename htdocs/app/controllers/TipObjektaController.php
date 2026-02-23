<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/TipObjekta.php';

class TipObjektaController extends BaseController {
    private $tipObjektaModel;
    
    public function __construct() {
        $this->tipObjektaModel = new TipObjekta();
    }
    
     public function index() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $types = $this->tipObjektaModel->getActiveTypes();
        $this->successResponse('Property types retrieved successfully', $types);
    }
    
     public function show() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('Property type ID is required', 400);
        }
        
        $type = $this->tipObjektaModel->find($id);
        if (!$type) {
            $this->errorResponse('Property type not found', 404);
        }
        
        $this->successResponse('Property type retrieved successfully', $type);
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
        
        $requiredFields = ['naziv'];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
        $typeId = $this->tipObjektaModel->createTipObjekta($input);
        
        if ($typeId) {
            $type = $this->tipObjektaModel->find($typeId);
            $this->successResponse('Property type created successfully', $type, 201);
        } else {
            $this->errorResponse('Failed to create property type', 400);
        }
    }
    
     public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('Property type ID is required', 400);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
        $success = $this->tipObjektaModel->update($id, $input);
        
        if ($success) {
            $type = $this->tipObjektaModel->find($id);
            $this->successResponse('Property type updated successfully', $type);
        } else {
            $this->errorResponse('Failed to update property type', 400);
        }
    }
    
     public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('Property type ID is required', 400);
        }
        
        $success = $this->tipObjektaModel->delete($id);
        
        if ($success) {
            $this->successResponse('Property type deleted successfully');
        } else {
            $this->errorResponse('Failed to delete property type', 400);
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
