<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/',          'AuthController::login');
$routes->get('/login',     'AuthController::login');
$routes->post('/login',    'AuthController::loginPost');
$routes->get('/register',  'AuthController::register');
$routes->post('/register', 'AuthController::registerPost');
$routes->get('/portfolio', 'AuthController::portfolio');
$routes->get('/logout',    'AuthController::logout');