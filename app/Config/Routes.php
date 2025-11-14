<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Rute API dikembalikan ke versi yang paling stabil
$routes->get('api/products', 'Home::productsByCategory', ['as' => 'api.products']);


// Rute Transaksi & Webhook
$routes->post('transaction/checkout', 'TransactionController::checkout', ['as' => 'transaction.checkout']);
$routes->post('webhook/midtrans', 'WebhookController::midtrans', ['as' => 'webhook.midtrans']);
$routes->post('webhook/digiflazz', 'DigiflazzWebhookController::handle', ['as' => 'webhook.digiflazz']);


// Rute Autentikasi
$routes->group('auth', static function ($routes) {
    $routes->get('login', 'AuthController::login', ['as' => 'login']);
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register', ['as' => 'register']);
    $routes->post('register', 'AuthController::attemptRegister');
    $routes->get('logout', 'AuthController::logout', ['as' => 'logout', 'filter' => 'login']);
});

// Rute Dashboard Pengguna (dilindungi filter login)
$routes->group('dashboard', ['filter' => 'login'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'dashboard']);
    $routes->get('history', 'DashboardController::history', ['as' => 'dashboard.history']);
});

// Rute Panel Admin (dilindungi filter login dan admin)
$routes->group('admin', ['filter' => ['login', 'admin']], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index', ['as' => 'admin.dashboard']);
    
    // Rute Manajemen Produk
    $routes->get('products', 'Admin\ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/sync', 'Admin\ProductController::sync', ['as' => 'admin.products.sync']);
    $routes->get('products/edit/(:num)', 'Admin\ProductController::edit/$1', ['as' => 'admin.products.edit']);
    $routes->post('products/update/(:num)', 'Admin\ProductController::update/$1', ['as' => 'admin.products.update']);
    $routes->post('products/delete-all', 'Admin\ProductController::deleteAll', ['as' => 'admin.products.delete_all']);

    // Rute Manajemen Transaksi
    $routes->get('transactions', 'Admin\TransactionController::index', ['as' => 'admin.transactions']);
    
    // Rute Manajemen Pengguna
    $routes->get('users', 'Admin\UserController::index', ['as' => 'admin.users']);

    // Rute untuk menyimpan pengaturan
    $routes->post('settings/update', 'Admin\SettingController::update', ['as' => 'admin.settings.update']);
});

