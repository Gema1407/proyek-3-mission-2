<?php

namespace Config;

// ... (kode bawaan lainnya) ...

$routes->get('/', 'Home::index');

// Rute untuk Mahasiswa
$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/create', 'Mahasiswa::create');
$routes->post('/mahasiswa/save', 'Mahasiswa::save');
$routes->delete('/mahasiswa/(:segment)', 'Mahasiswa::delete/$1');
$routes->get('/mahasiswa/edit/(:segment)', 'Mahasiswa::edit/$1');
$routes->post('/mahasiswa/update/(:segment)', 'Mahasiswa::update/$1');
$routes->get('/mahasiswa/(:segment)', 'Mahasiswa::detail/$1'); // <-- POTENSI MASALAH DI SINI