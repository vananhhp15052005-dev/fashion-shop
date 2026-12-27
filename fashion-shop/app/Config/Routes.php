<?php

use CodeIgniter\Router\RouteCollection;

// auth
$routes->match(['get', 'post'], 'register', 'AuthController::register');
$routes->match(['get', 'post'], 'login', 'AuthController::login');

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    // route danh muc
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/create', 'Admin\Categories::create');
    $routes->post('categories/store', 'Admin\Categories::store');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\Categories::delete/$1');

    // size route
    $routes->get('sizes', 'Admin\Sizes::index');
    $routes->get('sizes/create', 'Admin\Sizes::create');
    $routes->post('sizes/store', 'Admin\Sizes::store');
    $routes->get('sizes/edit/(:num)', 'Admin\Sizes::edit/$1');
    $routes->post('sizes/update/(:num)', 'Admin\Sizes::update/$1');
    $routes->post('sizes/delete/(:num)', 'Admin\Sizes::delete/$1');

    // colors
    $routes->get('colors', 'Admin\Colors::index');
    $routes->get('colors/create', 'Admin\Colors::create');
    $routes->post('colors/store', 'Admin\Colors::store');
    $routes->get('colors/edit/(:num)', 'Admin\Colors::edit/$1');
    $routes->post('colors/update/(:num)', 'Admin\Colors::update/$1');
    $routes->post('colors/delete/(:num)', 'Admin\Colors::delete/$1');

    // product route
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/new', 'Admin\Products::new');
    $routes->post('products', 'Admin\Products::create');
    $routes->get('products/(:num)/edit', 'Admin\Products::edit/$1');
    $routes->post('products/(:num)', 'Admin\Products::update/$1');
    $routes->post('products/(:num)/status', 'Admin\Products::toggle/$1');

    $routes->post('products/(:num)/variants/generate', 'Admin\ProductVariants::generate/$1');
    $routes->post('products/(:num)/variants', 'Admin\ProductVariants::update/$1');

    $routes->post('products/(:num)/images', 'Admin\ProductImages::upload/$1');
    $routes->post('products/(:num)/images/(:num)/primary', 'Admin\ProductImages::primary/$1/$2');
    $routes->post('products/(:num)/images/(:num)/delete', 'Admin\ProductImages::delete/$1/$2');

    // supplier route
    $routes->get('suppliers', 'Admin\Suppliers::index');
    $routes->get('suppliers/create', 'Admin\Suppliers::create');
    $routes->post('suppliers/store', 'Admin\Suppliers::store');
    $routes->get('suppliers/edit/(:num)', 'Admin\Suppliers::edit/$1');
    $routes->post('suppliers/update/(:num)', 'Admin\Suppliers::update/$1');
    $routes->post('suppliers/delete/(:num)', 'Admin\Suppliers::delete/$1');

    // import route
    $routes->get('imports', 'Admin\Imports::index');
    $routes->get('imports/create', 'Admin\Imports::create');
    $routes->post('imports/store', 'Admin\Imports::store');
    $routes->get('imports/(:num)', 'Admin\Imports::show/$1');
    $routes->get('imports/edit/(:num)', 'Admin\Imports::edit/$1');
    $routes->post('imports/update/(:num)', 'Admin\Imports::update/$1');
    $routes->post('imports/status/(:num)', 'Admin\Imports::status/$1');
    $routes->post('imports/delete/(:num)', 'Admin\Imports::delete/$1');

    // inventory route
    $routes->get('inventory', 'Admin\Inventory::index');
    $routes->post('inventory/adjust/(:num)', 'Admin\Inventory::adjust/$1');

    // order route
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/(:num)', 'Admin\Orders::show/$1');
    $routes->post('orders/status/(:num)', 'Admin\Orders::status/$1');

    // voucher route
    $routes->get('vouchers', 'Admin\Vouchers::index');
    $routes->get('vouchers/create', 'Admin\Vouchers::create');
    $routes->post('vouchers/store', 'Admin\Vouchers::store');
    $routes->get('vouchers/edit/(:num)', 'Admin\Vouchers::edit/$1');
    $routes->post('vouchers/update/(:num)', 'Admin\Vouchers::update/$1');
    $routes->post('vouchers/delete/(:num)', 'Admin\Vouchers::delete/$1');
});