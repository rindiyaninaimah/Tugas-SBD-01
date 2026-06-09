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
    $routes->post('produk/edit/(:any)', 'ProdukController::edit/$1');
    $routes->get('produk/delete/(:any)', 'ProdukController::delete/$1');
    $routes->get('download', 'ProdukController::download');
});

$routes->group('keranjang', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'TransaksiController::index');
    $routes->post('', 'TransaksiController::cart_add');
    $routes->post('edit', 'TransaksiController::cart_edit');
    $routes->get('delete/(:any)', 'TransaksiController::cart_delete/$1');
    $routes->get('clear', 'TransaksiController::cart_clear');
});

$routes->get('/keranjang', 'TransaksiController::index', ['filter' => 'auth']);