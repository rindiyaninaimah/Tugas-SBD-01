<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Memastikan namespace default mengarah ke Controllers
$routes->setDefaultNamespace('App\Controllers');

// 2. RUTE HALAMAN UTAMA (HOME)
// Ini adalah gerbang utama saat membuka localhost:8080
$routes->get('/', 'ProdukController::index');

// 3. RUTE AUTENTIKASI (Login & Logout)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// 4. GROUP RUTE UNTUK PRODUK (CRUD)
$routes->group('produk', function ($routes) {
    $routes->get('', 'ProdukController::index');
    $routes->post('', 'ProdukController::create');
    $routes->post('edit/(:any)', 'ProdukController::edit/$1');
    $routes->post('delete/(:any)', 'ProdukController::delete/$1');
    $routes->get('download', 'ProdukController::download');
});

// 5. GROUP RUTE UNTUK KERANJANG BELANJA
// Catatan: Jika filter 'auth' aktif, kamu harus login dulu agar tidak ditendang/error
$routes->group('keranjang', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'TransaksiController::index');
    $routes->post('', 'TransaksiController::cart_add');
    $routes->post('edit', 'TransaksiController::cart_edit');
    $routes->get('delete/(:any)', 'TransaksiController::cart_delete/$1');
    $routes->get('clear', 'TransaksiController::cart_clear');
    $routes->get('checkout', 'TransaksiController::checkout');
});

// 6. RUTE PROFIL, FAQ, & CONTACT
// Diarahkan sementara ke ProdukController atau HomeController agar serasi
$routes->get('profile', 'ProdukController::profile'); 
$routes->get('faq', 'ProdukController::faq');
$routes->get('contact', 'ProdukController::contact');

// 7. RUTE PROSES TRANSAKSI LAINNYA
$routes->get('checkout', 'TransaksiController::checkout', ['filter' => 'auth']);
$routes->post('buy', 'TransaksiController::buy', ['filter' => 'auth']);
$routes->get('history', 'TransaksiController::history', ['filter' => 'auth']);

$routes->get('ajax/destinations', 'TransaksiController::destinations', ['filter' => 'auth']);
$routes->get('ajax/costs', 'TransaksiController::costs', ['filter' => 'auth']);

$routes->resource('api/products', ['controller' => 'Api\ProdukController']);

$routes->get('api/transactions', 'Api\TransaksiController::index');