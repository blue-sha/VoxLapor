<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/balasan', 'Home::lapor');
// $routes->get('/', 'Dashboard::index', ['filter' => 'login']);
// $routes->get('arah', 'Home::arah', ['filter' => 'login']);          // BARU
// $routes->get('admin', 'Admin\Dashboard::index', ['filter' => 'role:admin']);
// $routes->get('lapor', 'Home::index');
// $routes->post('lapor/simpan', 'Lapor::simpan');
// $routes->get('detailAdmin/(:num)', 'Admin\Dashboard::detail/$1');

// PUBLIC ROUTES
$routes->get('/', 'Home::index');

// REDIRECT DASHBOARD Sesuai Role Setelah Login
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'login']);

// ADMIN ROUTES
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->resource('users', ['controller' => 'Admin\UserController']);
    $routes->get('settings', 'Admin\SettingController::index');
});

// PETUGAS ROUTES
$routes->group('petugas', ['filter' => 'role:petugas'], function ($routes) {
    $routes->get('/', 'Petugas::dashboard');
    $routes->get('keluhan', 'Petugas::keluhan');
    $routes->get('detail/(:num)', 'Petugas::detail/$1');
    $routes->get('balasan/(:num)', 'Petugas::balasan/$1');
    $routes->post('proses/(:num)', 'Petugas::proses/$1');
});

// USER ROUTES
$routes->group('petugas', ['filter' => 'role:user'], static function ($routes) {
    $routes->get('/', 'User\Dashboard::index');
    $routes->get('lapor', 'User\LaporanController::index');
    $routes->post('lapor/simpan', 'User\LaporanController::simpan');
    $routes->get('detail/(:num)', 'User\LaporanController::detail/$1');
});

// EXPORT ROUTES
$routes->group('ekspor', ['filter' => 'role:user, petugas, admin'], static function ($routes) {
    $routes->get('/', 'Export\ExportController::index');
    $routes->get('ekspor', 'Export\ExportController::exports');
    $routes->get('ekspor/(:num)', 'Export\ExportController::exportSingle/$1');
    $routes->get('ekspor/bulan/(:segment)', 'Export\ExportController::exportByMonth/$1');
    $routes->get('ekspor/minggu/(:segment)', 'Export\ExportController::exportByWeek/$1');
});