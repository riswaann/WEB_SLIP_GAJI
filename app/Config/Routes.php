<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('setup', 'Auth::setup');
$routes->post('setup', 'Auth::createAdmin');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('master/karyawan/import', 'MasterData::employeeImportForm');
    $routes->post('master/karyawan/import', 'MasterData::importEmployees');
    $routes->get('master/karyawan/template', 'MasterData::employeeTemplate');
    $routes->get('master/(:segment)', 'MasterData::index/$1');
    $routes->get('master/(:segment)/baru', 'MasterData::form/$1');
    $routes->get('master/(:segment)/edit/(:num)', 'MasterData::form/$1/$2');
    $routes->post('master/(:segment)/simpan', 'MasterData::save/$1');
    $routes->post('master/(:segment)/hapus/(:num)', 'MasterData::delete/$1/$2');

    $routes->get('default-gaji', 'Defaults::index');
    $routes->post('default-gaji/simpan', 'Defaults::save');
    $routes->post('default-gaji/simpan-massal', 'Defaults::saveBulk');
    $routes->post('default-gaji/hapus/(:num)', 'Defaults::delete/$1');

    $routes->get('periode', 'Periods::index');
    $routes->post('periode/simpan', 'Periods::save');
    $routes->post('periode/status/(:num)', 'Periods::toggle/$1');

    $routes->get('penggajian', 'Payroll::index');
    $routes->post('penggajian/generate', 'Payroll::generate');
    $routes->get('penggajian/slip/(:num)', 'Payroll::edit/$1');
    $routes->post('penggajian/slip/(:num)/simpan', 'Payroll::save/$1');
    $routes->post('penggajian/slip/(:num)/finalisasi', 'Payroll::finalize/$1');
    $routes->post('penggajian/slip/(:num)/buka-kembali', 'Payroll::reopen/$1');
    $routes->post('penggajian/slip/(:num)/hapus', 'Payroll::delete/$1');
    $routes->get('penggajian/slip/(:num)/cetak', 'Payroll::printSlip/$1');

    $routes->get('laporan', 'Reports::index');
    $routes->get('laporan/csv', 'Reports::csv');
    $routes->get('pengaturan', 'Settings::index');
    $routes->post('pengaturan/profil', 'Settings::profile');
    $routes->post('pengaturan/password', 'Settings::password');
});
