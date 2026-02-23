<?php
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/RealEstate.php';
require_once __DIR__ . '/../models/RealEstateImage.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class RealEstateController extends BaseController {
    private $realEstateModel;
    private $imageModel;
    private $authMiddleware;
    
    public function __construct() {
        $this->realEstateModel = new RealEstate();
        $this->imageModel = new RealEstateImage();
        $this->authMiddleware = new AuthMiddleware();
    }
    
     public function index() {

            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                $this->errorResponse('Method not allowed', 405);
            }

            $realEstates = $this->realEstateModel->getRealEstateWithParams($_GET["title"],$_GET["city"],$_GET["type"]);
            foreach ($realEstates as &$estate) {
                $images = $this->imageModel->getImagesByPost($estate["id"]);
                $estate["images"] = $images;
            }
            unset($estate);

            $this->successResponse('Real estates retrieved successfully', $realEstates);


    }
    
     public function active() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $realEstates = $this->realEstateModel->getActiveRealEstate();
        $this->successResponse('Active real estates retrieved successfully', $realEstates);
    }
    
     public function show() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }

        

            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $pathParts = explode('/', trim($path, '/'));
            $id = $pathParts[1];


        $realEstate = $this->realEstateModel->getRealEstateWithDetails($id);

        if (!$realEstate) {
            $this->errorResponse('Real estate not found', 404);
        }
        
        $images = $this->imageModel->getImagesByPost($id);
        $realEstate['images'] = $images;
        
        $this->successResponse('Real estate retrieved successfully', $realEstate);
    }

    public function showImages() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }



        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        $id = $pathParts[1];

        $images = $this->imageModel->getImagesByPost($id);
        $realEstate['images'] = $images;

        $this->successResponse('Real estate retrieved successfully', $realEstate);
    }

     public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
        
         $input['owner'] = $user['user_id'];

        $requiredFields = ['title', 'city', 'adress', 'typeObject', 'numberOfRooms', 'area', 'price', 'description' ];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
        $realEstateId = $this->realEstateModel->createRealEstate($input);
        
        if ($realEstateId) {
            $realEstate = $this->realEstateModel->getRealEstateWithDetails($realEstateId);
            $this->successResponse('Real estate created successfully', $realEstateId, 201);
        } else {
            $this->errorResponse('Failed to create real estate', 400);
        }
    }
    
     public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->errorResponse('Method not allowed', 405);
        }

        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        $id = $pathParts[1];
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        
        $success = $this->realEstateModel->updateRealEstate($id, $input);
        
        if ($success) {
            $realEstate = $this->realEstateModel->getRealEstateWithDetails($id);
            $this->successResponse('Real estate updated successfully', $realEstate);
        } else {
            $this->errorResponse('Failed to update real estate', 400);
        }
    }
    
     public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->errorResponse('Method not allowed', 405);
        }

        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        $id = $pathParts[1];
        
         $this->imageModel->deleteImagesByPost($id);
        
        $success = $this->realEstateModel->delete($id);
        
        if ($success) {
            $this->successResponse('Real estate deleted successfully');
        } else {
            $this->errorResponse('Failed to delete real estate', 400);
        }
    }
    
     public function byOwner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->errorResponse('Method not allowed', 405);
        }

        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));
        $id = $pathParts[2];
        
        $realEstates = $this->realEstateModel->getRealEstateByOwner($id);
        $this->successResponse('Real estates retrieved successfully', $realEstates);
    }
    
     public function search() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $filters = $this->sanitizeInput($input);
        $realEstates = $this->realEstateModel->searchRealEstate($filters);
        
        $this->successResponse('Search completed successfully', $realEstates);
    }
    
     public function addImage() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->errorResponse('Method not allowed', 405);
        }

        $id = $this->getRouteParam('id');
        if ($id) {
         }
        else{
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $pathParts = explode('/', trim($path, '/'));
            $id = $pathParts[1];

        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->errorResponse('Invalid JSON input');
        }
        
        $input = $this->sanitizeInput($input);
        $input['id_post'] = $id;
        
        $requiredFields = [];
        $errors = $this->validateRequired($input, $requiredFields);
        
        if (!empty($errors)) {
            $this->errorResponse('Validation failed', 400, $errors);
        }
        
        $imageId = $this->imageModel->createImage($input);
        
        if ($imageId) {
            $image = $this->imageModel->find($imageId);
            $this->successResponse('Image added successfully', $image, 201);
        } else {
            $this->errorResponse('Failed to add image', 400);
        }
    }
    
     public function deleteImage() {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->errorResponse('Method not allowed', 405);
        }
        
        $imageId = $this->getRouteParam('imageId');
        if (!$imageId) {
            $this->errorResponse('Image ID is required', 400);
        }
        
        $success = $this->imageModel->delete($imageId);
        
        if ($success) {
            $this->successResponse('Image deleted successfully');
        } else {
            $this->errorResponse('Failed to delete image', 400);
        }
    }
    
    private function getRouteParam($param) {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', trim($path, '/'));

         $routes = [
            'realestate' => 1,
            'realestatee'=>1,
            'owner' => 2,
            'images' => 2,
            'imageId' => 3
        ];
        
        $index = $routes[$param] ?? null;
        return $index ? ($pathParts[$index] ?? null) : null;
    }
}
