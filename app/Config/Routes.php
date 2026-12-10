<?php

use CodeIgniter\Commands\Utilities\Routes;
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
$routes->get('/', 'PublicController::index');
$routes->get('beranda', 'PublicController::beranda');
$routes->get('login', 'PublicController::login');
$routes->get('register', 'PublicController::register');

// REDIRECT DASHBOARD Sesuai Role Setelah Login
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'login']);

// ADMIN ROUTES
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\AdminController::index');
    $routes->resource('users', ['controller' => 'Admin\UserController']);
    $routes->get('pengesahan', 'Admin\AdminController::pengesahan');
    $routes->get('detail/(:num)', 'Admin\AdminController::detail/$1');
    $routes->post('sahkan/(:num)', 'Admin\PengesahanController::sahkan/$1');
    $routes->post('tambah-kepala-unit', 'Admin\PengesahanController::tambahKepalaUnit');
    $routes->put('update-kepala-unit', 'Admin\PengesahanController::updateKepalaUnit');
    $routes->get('settings', 'Admin\SettingController::index');
});

// PETUGAS ROUTES
$routes->group('petugas', ['filter' => 'role:petugas'], function ($routes) {
    $routes->get('dashboard', 'Petugas\PetugasController::dashboard');
    $routes->get('keluhan', 'Petugas\PetugasController::keluhan');
    $routes->get('detail/(:num)', 'Petugas\PetugasController::detail/$1');
    $routes->get('balasan/(:num)', 'Petugas\PetugasController::balasan/$1');
    $routes->post('proses/(:num)', 'Petugas\PetugasController::proses/$1');
    $routes->post('setujui/(:num)', 'Petugas\PetugasController::setujui/$1');
    $routes->post('tolak/(:num)', 'Petugas\PetugasController::tolak/$1');
});

// USER ROUTES
$routes->group('user', ['filter' => 'role:user'], static function ($routes) {
    $routes->get('dashboard', 'User\UserController::index');
    $routes->get('lapor', 'User\LaporanController::index');
    $routes->post('lapor/simpan', 'User\LaporanController::simpan');
    $routes->get('detail/(:num)', 'User\LaporanController::detail/$1');
    $routes->get('riwayat', 'User\UserController::riwayat');
});


$routes->group('ekspor', ['filter' => 'role:user, petugas, admin'], static function ($routes) {
    $routes->get('ekspor', 'Export\ExportController::index');
    $routes->get('ekspor/(:num)', 'Export\ExportController::exportSingle/$1');
    $routes->get('ekspor/bulan/(:segment)', 'Export\ExportController::exportByMonth/$1');
    $routes->get('ekspor/minggu/(:segment)', 'Export\ExportController::exportByWeek/$1');
});
$routes->group('avatar', ['filter' => 'role:user, petugas, admin'], static function ($routes) {
    $routes->get('profil', 'Profil\ProfilController::index');
    $routes->post('update', 'Profil\ProfilController::update', ['filter' => 'login']);
});
$routes->group('ttd', ['filter' => 'role:user,petugas,admin'], static function ($routes) {
    $routes->get('ttd', 'TTD\TandaTanganController::simpan');
});
