<?php

use CodeIgniter\Router\RouteCollection;
/**
 * @var RouteCollection $routes
 */

/**
 * Routes untuk CRUD Gambar
 */
$routes->get('/', 'Home::index');
$routes->get('/images', 'ImageController::index');
$routes->get('/login', 'AuthController::login');
$routes->get('/register', 'AuthController::register');
$routes->post('/auth/attemptRegister', 'AuthController::attemptRegister');
$routes->post('/auth/attemptLogin', 'AuthController::attemptLogin');
$routes->get('/auth/logout', 'AuthController::logout');
$routes->get('/images/create', 'ImageController::create');
$routes->post('/images/store', 'ImageController::store');
$routes->get('/images/myGallery', 'ImageController::myGallery');
$routes->get('/images/show/(:num)', 'ImageController::show/$1');
$routes->get('/images/edit/(:num)', 'ImageController::edit/$1');
$routes->post('/images/update/(:num)', 'ImageController::update/$1');
$routes->get('/images/delete/(:num)', 'ImageController::delete/$1');
$routes->get('/images/like/(:num)', 'ImageController::Like/$1');
$routes->post('/comments/store', 'CommentController::store');
$routes->post('images/buy/(:num)', 'ImageController::buy/$1');
$routes->get('images/buyers/(:num)', 'ImageController::buyers/$1');