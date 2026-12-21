<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Authentication (public)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::storeRegister');
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');
$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password/(:segment)', 'Auth::updatePassword/$1');

// Signed-in area (any active role)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Leads CRM (admin + staff only; customers get 403)
$routes->group('leads', ['filter' => ['auth', 'staff']], static function ($routes) {
    $routes->get('/', 'Leads::index');
    $routes->get('new', 'Leads::new');
    $routes->post('/', 'Leads::create');
    $routes->get('export', 'Leads::export');
    $routes->get('(:num)', 'Leads::show/$1');
    $routes->get('(:num)/edit', 'Leads::edit/$1');
    $routes->post('(:num)/edit', 'Leads::update/$1');
    $routes->post('(:num)/status', 'Leads::updateStatus/$1');
    $routes->post('(:num)/notes', 'Leads::addNote/$1');
    $routes->post('(:num)/delete', 'Leads::delete/$1');
});

// Admin-only area
$routes->group('admin', ['filter' => ['auth', 'admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('users', 'Users::index');
    $routes->get('users/new', 'Users::new');
    $routes->post('users', 'Users::create');
    $routes->get('users/(:num)/edit', 'Users::edit/$1');
    $routes->post('users/(:num)/edit', 'Users::update/$1');
    $routes->post('users/(:num)/deactivate', 'Users::deactivate/$1');
    $routes->post('users/(:num)/activate', 'Users::activate/$1');
    $routes->get('settings', 'Settings::index');
    $routes->post('settings', 'Settings::update');
});
