<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Dashboard');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// ========== PUBLIC ROUTES ==========
$routes->get('/', 'Dashboard::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

// ========== PROTECTED ROUTES ==========
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/rooms', 'Rooms::index');
    $routes->get('/rooms/view/(:num)', 'Rooms::view/$1');
    $routes->get('/bookings', 'Bookings::index');
    $routes->get('/bookings/create/(:num)', 'Bookings::create/$1');
    $routes->post('/bookings/store', 'Bookings::store');
    $routes->get('/bookings/cancel/(:num)', 'Bookings::cancel/$1');
    $routes->post('/bookings/checkAvailability', 'Bookings::checkAvailability');
    $routes->get('/booked', 'Booked::index');
    $routes->get('/booked/details/(:num)', 'Booked::details/$1');
});

// ========== ADMIN ROUTES ==========
// Admin Dashboard
$routes->get('admin', 'Admin::index', ['filter' => 'admin']);
$routes->get('admin/dashboard', 'Admin::index', ['filter' => 'admin']);

// Admin - Users
$routes->get('admin/users', 'Admin::users', ['filter' => 'admin']);
$routes->get('admin/users/delete/(:num)', 'Admin::deleteUser/$1', ['filter' => 'admin']);

// Admin - Rooms
$routes->get('admin/rooms', 'Admin::rooms', ['filter' => 'admin']);
$routes->get('admin/rooms/create', 'Admin::createRoom', ['filter' => 'admin']);
$routes->post('admin/rooms/store', 'Admin::storeRoom', ['filter' => 'admin']);
$routes->get('admin/rooms/edit/(:num)', 'Admin::editRoom/$1', ['filter' => 'admin']);
$routes->post('admin/rooms/update/(:num)', 'Admin::updateRoom/$1', ['filter' => 'admin']);
$routes->get('admin/rooms/delete/(:num)', 'Admin::deleteRoom/$1', ['filter' => 'admin']);

// Admin - Bookings
$routes->get('admin/bookings', 'Admin::bookings', ['filter' => 'admin']);
$routes->get('admin/bookings/delete/(:num)', 'Admin::deleteBooking/$1', ['filter' => 'admin']);

// Admin - Logs
$routes->get('admin/logs', 'Admin::logs', ['filter' => 'admin']);

// Admin - Reports
$routes->get('admin/reports', 'Admin::reports', ['filter' => 'admin']);