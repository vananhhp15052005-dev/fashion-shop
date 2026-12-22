<?php

use CodeIgniter\Router\RouteCollection;

// auth
$routes->match(['get', 'post'], 'register', 'AuthController::register');
$routes->match(['get', 'post'], 'login', 'AuthController::login');

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
});