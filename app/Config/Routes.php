<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ProdukController::index');
$routes->get('/profile', 'Profile::index');


$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('produk', function ($routes) {
    $routes->get('produk', 'ProdukController::index');
    $routes->post('produk/create', 'ProdukController::create');
    $routes->post('produk/edit/(:num)', 'ProdukController::edit/$1');
    $routes->get('produk/delete/(:num)', 'ProdukController::delete/$1');
});

$routes->get('/keranjang', 'TransaksiController::index', ['filter' => 'auth']);