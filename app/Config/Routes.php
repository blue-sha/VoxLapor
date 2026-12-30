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
$routes->get('login', '\App\Controllers\AuthController::login', ['as' => 'login']);
$routes->post('login', '\App\Controllers\AuthController::attemptLogin');
$routes->get('logout', '\App\Controllers\AuthController::logout', ['as' => 'logout']);
$routes->get('ekspor/detail/(:num)', 'Export\ExportController::detail/$1', ['filter' => 'login']);

// REDIRECT DASHBOARD Sesuai Role Setelah Login
$routes->get('dashboard', 'PublicController::index', ['filter' => 'login']);
$routes->get('detail/(:num)', 'PublicController::detail/$1', ['filter' => 'login']);
$routes->post('keluhan/detail', 'PublicController::detail', ['filter' => 'login']);
$routes->post('keluhan', 'PublicController::hide', ['filter' => 'login']);

// ADMIN ROUTES
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\AdminController::index');
    $routes->resource('users', ['controller' => 'Admin\UserController', 'except' => ['new', 'edit', 'show']]);
    $routes->get('pengesahan', 'Admin\AdminController::pengesahan');
    $routes->get('detail', 'Admin\AdminController::detail');
    $routes->post('users/activation/(:num)', 'Admin\UserController::activation/$1');
    $routes->get('users/deleted', 'Admin\UserController::deleted');
    $routes->post('sahkan/(:num)', 'Admin\PengesahanController::sahkan/$1');
    $routes->post('tambah-kepala-unit', 'Admin\PengesahanController::tambahKepalaUnit');
    $routes->put('update-kepala-unit', 'Admin\PengesahanController::updateKepalaUnit');
    $routes->get('settings', 'Admin\SettingController::index');
    $routes->post('settings/save', 'Admin\SettingController::save');
    $routes->get('users/generate-password', 'Admin\UserController::generatePassword');
    $routes->get('users/track/(:num)', 'Admin\UserController::track/$1');
    $routes->get('settings/lokasi', 'Admin\LokasiSarprasController::index');
    $routes->post('settings/lokasi/save', 'Admin\LokasiSarprasController::save');
    $routes->post('settings/lokasi/koordinat', 'Admin\LokasiSarprasController::saveKoordinat');
});

// KEPALA UNIT ROUTES
$routes->group('kepalaunit', ['filter' => 'role:kepalaunit'], static function ($routes) {
    $routes->get('dashboard', 'KepalaUnit\KepalaUnitController::index');
    $routes->get('detail', 'KepalaUnit\KepalaUnitController::detail');
    $routes->get('pengesahan', 'KepalaUnit\KepalaUnitController::pengesahan');
    $routes->post('pengesahan/(:num)', 'KepalaUnit\PengesahanController::pengesahan/$1');
    $routes->post('revisi/(:num)', 'KepalaUnit\RevisiController::revisi/$1');
});

// PETUGAS ROUTES
$routes->group('petugas', ['filter' => 'role:petugas'], function ($routes) {
    $routes->get('dashboard', 'Petugas\PetugasController::dashboard');
    $routes->get('keluhan', 'Petugas\PetugasController::keluhan');
    $routes->get('detail', 'Petugas\PetugasController::detail');
    $routes->post('setujui/(:num)', 'Petugas\PetugasController::setujui/$1');
    $routes->post('tolak/(:num)', 'Petugas\PetugasController::tolak/$1');
    $routes->post('ajukan/(:num)', 'Petugas\PetugasController::menunggu_pengesahan/$1');
    $routes->get('tanggap/(:num)', 'Petugas\TanggapanController::tanggap/$1');
    $routes->post('tanggapan/(:num)', 'Petugas\TanggapanController::simpan/$1');
    $routes->get('lihat/(:num)', 'Petugas\TanggapanController::lihat/$1');
    $routes->post('revisi/(:num)', 'Petugas\TanggapanController::revisi/$1');
});

$routes->group('admin/settings/lokasi', ['filter' => 'role:petugas'], static function ($routes) {$routes->get('/', 'Admin\LokasiSarprasController::index');
    $routes->post('create', 'Admin\LokasiSarprasController::create');$routes->post('save', 'Admin\LokasiSarprasController::save');
    $routes->post('koordinat', 'Admin\LokasiSarprasController::saveKoordinat');$routes->post('delete', 'Admin\LokasiSarprasController::delete');
});


// USER ROUTES
$routes->group('user', ['filter' => 'role:user'], static function ($routes) {
    $routes->get('dashboard', 'User\UserController::index');
    $routes->get('lapor', 'User\UserController::lapor');
    $routes->post('lapor/simpan', 'User\LaporanController::simpan');
    $routes->post('hide', 'User\LaporanController::hide');
    $routes->get('detail', 'User\LaporanController::detail');
    $routes->get('lapor/edit/(:num)', 'User\LaporanController::edit/$1');
    $routes->post('lapor/update/(:num)', 'User\LaporanController::update/$1');
    $routes->post('lapor/hapus', 'User\LaporanController::hapus');
});

// EKSPOR
$routes->group('ekspor', ['filter' => 'role:user,petugas,kepalaunit,admin'], static function ($routes) {
    $routes->get('/', 'Export\ExportController::index');
    $routes->get('dokumentasi/(:num)', 'Export\ExportController::exportWithDokumentasi/$1');
    $routes->get('mingguan', 'Export\ExportController::exportWeekly');
    $routes->get('bulanan', 'Export\ExportController::exportMonthly');
    $routes->post('pilihan', 'Export\ExportController::exportSelected');
    $routes->post('buka', 'Export\ExportController::openByRef');
});

// PROFIL (avatar)
$routes->group('avatar', ['filter' => 'role:user,petugas,admin'], static function ($routes) {
    $routes->get('profil', 'Profil\ProfilController::index');
    $routes->post('update', 'Profil\ProfilController::update');
});
