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

    // Matkul/Course
    $routes->get('courses/edit/(:segment)', 'AdminController::editCourse/$1');
    $routes->post('courses/update/(:segment)', 'AdminController::updateCourse/$1');
    $routes->get('courses/delete/(:segment)', 'AdminController::deleteCourse/$1');
    $routes->post('students/create', 'AdminController::createStudent');
    $routes->get('students/edit/(:segment)', 'AdminController::editStudent/$1');
    $routes->post('students/update/(:segment)', 'AdminController::updateStudent/$1');
    $routes->get('students/delete/(:num)', 'AdminController::deleteStudent/$1');


    // Mahasiswa
    $routes->get('students', 'AdminController::manageStudents');
});



// Rute untuk Halaman Mahasiswa
$routes->group('mahasiswa', ['filter' => ['auth', 'role:mahasiswa']], function ($routes) {
    $routes->get('dashboard', 'MahasiswaController::index');
    $routes->post('enroll', 'MahasiswaController::enroll');
    $routes->get('my-courses', 'MahasiswaController::myCourses');
    $routes->get('cancel-enrollment/(:segment)', 'MahasiswaController::cancelEnrollment/$1');
    $routes->post('enroll/batch', 'MahasiswaController::batchEnroll');
});
