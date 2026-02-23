<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/City.php';

class CityController extends BaseController {
    private $cityModel;
    
    public function __construct() {
        $this->cityModel = new City();
    }
    
     public function index() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $cities = $this->cityModel->findAll();
        $this->successResponse('Cities retrieved successfully', $cities);
    }
    
     public function show() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('City ID is required', 400);
        }
        
        $city = $this->cityModel->find($id);
        if (!$city) {
            $this->errorResponse('City not found', 404);
        }
        
        $this->successResponse('City retrieved successfully', $city);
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
        
        $requiredFields = ['city', 'zip', 'opstina'];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
        $cityId = $this->cityModel->createCity($input);
        
        if ($cityId) {
            $city = $this->cityModel->find($cityId);
            $this->successResponse('City created successfully', $city, 201);
        } else {
            $this->errorResponse('Failed to create city', 400);
        }
    }
    
     public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('City ID is required', 400);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
        $success = $this->cityModel->update($id, $input);
        
        if ($success) {
            $city = $this->cityModel->find($id);
            $this->successResponse('City updated successfully', $city);
        } else {
            $this->errorResponse('Failed to update city', 400);
        }
    }
    
     public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $id = $this->getRouteParam('id');
        if (!$id) {
            $this->errorResponse('City ID is required', 400);
        }
        
        $success = $this->cityModel->delete($id);
        
        if ($success) {
            $this->successResponse('City deleted successfully');
        } else {
            $this->errorResponse('Failed to delete city', 400);
        }
    }
    
     public function byOpstina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $opstina = $this->getRouteParam('opstina');
        if (!$opstina) {
            $this->errorResponse('Opstina is required', 400);
        }
        
        $cities = $this->cityModel->getCitiesByOpstina($opstina);
        $this->successResponse('Cities retrieved successfully', $cities);
    }
    
     public function search() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $searchTerm = $this->getRouteParam('term');
        if (!$searchTerm) {
            $this->errorResponse('Search term is required', 400);
        }
        
        $cities = $this->cityModel->searchCities($searchTerm);
        $this->successResponse('Search completed successfully', $cities);
    }
    
     public function opstine() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $opstine = $this->cityModel->getAllOpstine();
        $this->successResponse('Opstine retrieved successfully', $opstine);
    }
    
    private function getRouteParam($param) {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        
        $routes = [
            'id' => 1,
            'opstina' => 2,
            'term' => 2
        ];
        
        $index = $routes[$param] ?? null;
        return $index ? ($pathParts[$index] ?? null) : null;
    }
}
