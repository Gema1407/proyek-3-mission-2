<?php

namespace Config;

$routes->get('/', 'Home::index');

$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/(:segment)', 'Mahasiswa::detail/$1'); 