<?php

namespace Config;

use Config\Services;

$routes = Services::routes();

// Halaman publik
$routes->get('/', 'UserController::topup');
$routes->get('/login', 'LoginController::login');
$routes->post('/login', 'LoginController::login_process');
$routes->get('/register', 'LoginController::register');
$routes->post('/register_process', 'LoginController::register_process');

// Area admin: wajib login DAN berperan admin ('auth:admin').
// Aksi yang mengubah data memakai POST agar dilindungi token CSRF.
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('logout', 'AdminController::logout');

    // Game
    $routes->get('manage_games', 'AdminController::manageGames');
    $routes->get('games/add', 'AdminController::addGame');
    $routes->post('games/save', 'AdminController::saveGame');
    $routes->get('games/edit/(:num)', 'AdminController::editGame/$1');
    $routes->post('games/update/(:num)', 'AdminController::updateGame/$1');
    $routes->post('games/delete/(:num)', 'AdminController::deleteGame/$1');

    // Paket
    $routes->get('manage_packages', 'AdminController::managePackages');
    $routes->get('packages/manage_items/(:num)', 'AdminController::manageItems/$1');
    $routes->get('packages/add/(:num)', 'AdminController::addPackage/$1');
    $routes->post('packages/save', 'AdminController::savePackage');
    $routes->get('packages/edit/(:num)', 'AdminController::editPackage/$1');
    $routes->post('updatePackage/(:num)', 'AdminController::updatePackage/$1');
    $routes->post('packages/delete/(:num)', 'AdminController::delete/$1');

    // Transaksi
    $routes->get('transactions', 'TransactionController::index');
    $routes->get('transactions/create', 'TransactionController::create');
    $routes->post('transactions/store', 'TransactionController::store');
    $routes->get('transactions/edit/(:num)', 'TransactionController::edit/$1');
    $routes->post('transactions/update/(:num)', 'TransactionController::update/$1');
    $routes->post('transactions/delete/(:num)', 'TransactionController::delete/$1');
});

// Area pengguna: wajib login
$routes->group('user', ['filter' => 'auth'], function ($routes) {
    $routes->get('topup', 'UserController::topup');
    $routes->get('topup_game/(:num)', 'UserController::topup_game/$1');
    $routes->post('topup_process', 'UserController::topup_process');
    $routes->get('logout', 'LoginController::logout');
});
