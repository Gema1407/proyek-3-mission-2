<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::index');
$routes->get('/login/(:segment)', 'AuthController::login/$1');
$routes->get('/register/(:segment)', 'AuthController::register/$1');
$routes->get('/logout', 'AuthController::logout');

// Rute untuk memproses data dari form
$routes->group('auth', function ($routes) {
    $routes->post('processLogin', 'AuthController::processLogin');
    $routes->post('processRegister', 'AuthController::processRegister');
});

// Rute untuk Halaman Admin
$routes->group('admin', ['filter' => ['auth', 'role:admin']], function ($routes) {
    $routes->get('dashboard', 'AdminController::index'); 
    $routes->post('courses/create', 'AdminController::createCourse');
});



// Rute untuk Halaman Mahasiswa
$routes->group('mahasiswa', ['filter' => ['auth', 'role:mahasiswa']], function ($routes) {
    $routes->get('dashboard', 'MahasiswaController::index');
});