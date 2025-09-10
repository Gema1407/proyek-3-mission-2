<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Mahasiswa::index');
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('mahasiswa/daftar', 'Mahasiswa::daftar');
    $routes->get('mahasiswa/detail/(:segment)', 'Mahasiswa::detail/$1');
});