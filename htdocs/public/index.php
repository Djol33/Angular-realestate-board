<?php
session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', 0);
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Max-Age: 3600");

 if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/Router.php';


$router = new Router();

// Authentication routes
$router->post('/register', 'AuthController', 'register');
$router->post('/login', 'AuthController', 'login');
$router->post('/refresh-token', 'AuthController', 'refreshToken');
$router->get('/profile', 'AuthController', 'profile');
$router->put('/profile', 'AuthController', 'updateProfile');
$router->get('/header', 'HeaderController', 'getHeader');


// User management routes
$router->get('/users', 'UserController', 'index');
$router->get('/users/{id}', 'UserController', 'show');
$router->post('/users', 'UserController', 'create');
$router->put('/users/{id}', 'UserController', 'update');
$router->delete('/users/{id}', 'UserController', 'delete');
$router->put('/users/{id}/change-password', 'UserController', 'changePassword');
$router->put('/users/{id}/activate', 'UserController', 'activate');
$router->put('/users/{id}/deactivate', 'UserController', 'deactivate');

// Real Estate routes
$router->get('/realestate', 'RealEstateController', 'index');
$router->get('/realestate/active', 'RealEstateController', 'active');
$router->get('/realestatee/{id}', 'RealEstateController', 'show');


$router->get('/realestate/{id}/images', 'RealEstateController', 'showImages');

$router->post('/realestate', 'RealEstateController', 'create');
$router->put('/realestate/{id}', 'RealEstateController', 'update');
$router->delete('/realestate/{id}', 'RealEstateController', 'delete');
$router->get('/realestate/owner/{ownerId}', 'RealEstateController', 'byOwner');
$router->post('/realestate/search', 'RealEstateController', 'search');
$router->post('/realestate/{id}/images', 'RealEstateController', 'addImage');
$router->delete('/realestate/{id}/images/{imageId}', 'RealEstateController', 'deleteImage');

// City routes
$router->get('/cities', 'CityController', 'index');
$router->get('/cities/{id}', 'CityController', 'show');
$router->post('/cities', 'CityController', 'create');
$router->put('/cities/{id}', 'CityController', 'update');
$router->delete('/cities/{id}', 'CityController', 'delete');
$router->get('/cities/opstina/{opstina}', 'CityController', 'byOpstina');
$router->get('/cities/search/{term}', 'CityController', 'search');
$router->get('/cities/opstine', 'CityController', 'opstine');

// Property Type routes
$router->get('/tip-objekta', 'TipObjektaController', 'index');
$router->get('/tip-objekta/{id}', 'TipObjektaController', 'show');
$router->post('/tip-objekta', 'TipObjektaController', 'create');
$router->put('/tip-objekta/{id}', 'TipObjektaController', 'update');
$router->delete('/tip-objekta/{id}', 'TipObjektaController', 'delete');

// Wishlist routes
$router->get('/wishlist/{userId}', 'WishlistController', 'index');
$router->post('/wishlist', 'WishlistController', 'add');
$router->delete('/wishlist', 'WishlistController', 'remove');
$router->get('/wishlist/check/{userId}/{realEstateId}', 'WishlistController', 'check');

// Survey routes
$router->get('/surveys', 'SurveyController', 'index');
$router->get('/surveys/active', 'SurveyController', 'active');
$router->get('/surveys/{id}', 'SurveyController', 'show');
$router->post('/surveys', 'SurveyController', 'create');
$router->put('/surveys/{id}', 'SurveyController', 'update');
$router->delete('/surveys/{id}', 'SurveyController', 'delete');

// Support routes
$router->get('/support', 'SupportController', 'index');
$router->get('/support/{id}', 'SupportController', 'show');
$router->post('/support', 'SupportController', 'create');
$router->put('/support/{id}', 'SupportController', 'update');
$router->delete('/support/{id}', 'SupportController', 'delete');
$router->get('/support/unread', 'SupportController', 'unread');
$router->get('/support/read', 'SupportController', 'read');
$router->put('/support/{id}/mark-read', 'SupportController', 'markRead');
$router->put('/support/{id}/mark-unread', 'SupportController', 'markUnread');
$router->get('/support/user/{userId}', 'SupportController', 'byUser');


 $router->dispatch();

