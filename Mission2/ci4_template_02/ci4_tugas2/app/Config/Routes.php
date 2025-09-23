<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Mahasiswa::index');
$routes->get('mahasiswa/daftar', 'Mahasiswa::daftar');
$routes->get('mahasiswa/detail/(:segment)', 'Mahasiswa::detail/$1');
