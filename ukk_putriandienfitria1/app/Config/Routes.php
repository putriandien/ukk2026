<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth Routes
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/loginProcess', 'Auth::loginProcess');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/registerProcess', 'Auth::registerProcess');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');


// Admin Routes (hanya admin yang bisa akses)
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    $routes->get('user', 'Admin\User::index');
    $routes->get('user/detail/(:num)', 'Admin\User::detail/$1');
    $routes->post('user/store', 'Admin\User::store');
    $routes->post('user/update/(:num)', 'Admin\User::update/$1');
    $routes->post('user/delete/(:num)', 'Admin\User::delete/$1');
    $routes->post('user/toggleStatus/(:num)', 'Admin\User::toggleStatus/$1');

    $routes->get('alat', 'Admin\Alat::index');
    $routes->post('alat/store', 'Admin\Alat::store');
    $routes->post('alat/update/(:num)', 'Admin\Alat::update/$1');
    $routes->get('alat/detail/(:num)', 'Admin\Alat::detail/$1');
    $routes->post('admin/alat/delete/(:num)', 'Admin\Alat::delete/$1');
    $routes->post('alat/toggle-status/(:num)', 'Admin\Alat::toggleStatus/$1');

    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->post('kategori/store', 'Admin\Kategori::store');
    $routes->get('kategori/detail/(:num)', 'Admin\Kategori::detail/$1');
    $routes->post('kategori/update/(:num)', 'Admin\Kategori::update/$1');
    $routes->post('kategori/delete/(:num)', 'Admin\Kategori::delete/$1');

    $routes->get('peminjaman', 'Admin\Peminjaman::index');
    $routes->get('peminjaman/detail/(:num)', 'Admin\Peminjaman::detail/$1');
    $routes->post('peminjaman/store', 'Admin\Peminjaman::store');
    $routes->post('peminjaman/update/(:num)', 'Admin\Peminjaman::update/$1');
    $routes->post('peminjaman/delete/(:num)', 'Admin\Peminjaman::delete/$1');

    $routes->get('pengembalian', 'Admin\Pengembalian::index');
    $routes->post('pengembalian/store', 'Admin\Pengembalian::store');
    $routes->get('pengembalian/detail/(:num)', 'Admin\Pengembalian::detail/$1');
    $routes->post('pengembalian/update/(:num)', 'Admin\Pengembalian::updatePengembalian/$1');
    $routes->post('pengembalian/delete/(:num)', 'Admin\Pengembalian::delete/$1');
    $routes->post('pengembalian/update-denda', 'Admin\Pengembalian::updateDenda');
    
    $routes->get('log-aktivitas', 'Admin\LogAktivitas::index');
});


// Petugas Routes
$routes->group('petugas', ['filter' => 'auth:petugas'], function($routes) {
    $routes->get('dashboard', 'Petugas\Dashboard::index');

    $routes->get('peminjaman', 'Petugas\Peminjaman::index');
    $routes->get('peminjaman/approve/(:num)', 'Petugas\Peminjaman::approve/$1');
    $routes->get('peminjaman/reject/(:num)', 'Petugas\Peminjaman::reject/$1');
    $routes->get('peminjaman/serahkan/(:num)', 'Petugas\Peminjaman::serahkan/$1');
    $routes->get('peminjaman/bukti-serah-terima/(:num)', 'Petugas\Peminjaman::buktiSerahTerima/$1');

    $routes->get('pengembalian', 'Petugas\Pengembalian::index');
    $routes->post('pengembalian/store', 'Petugas\Pengembalian::store');
    $routes->get('pengembalian/delete/(:num)', 'Petugas\Pengembalian::delete/$1');
    $routes->get('pengembalian/cetak/(:num)', 'Petugas\Pengembalian::cetak/$1');

    $routes->get('laporan', 'Petugas\Laporan::index');
    $routes->get('laporan/export-pdf', 'Petugas\Laporan::exportPDF');
    $routes->get('laporan/export-excel', 'Petugas\Laporan::exportExcel');
});

// Peminjam Routes
$routes->group('peminjam', ['filter' => 'auth:peminjam'], function($routes) {
    $routes->get('dashboard', 'Peminjam\Dashboard::index');
    
    // Daftar Alat (Read Only - Lihat & Pilih)
    $routes->get('alat', 'Peminjam\Alat::index');
    $routes->get('alat/detail/(:num)', 'Peminjam\Alat::detail/$1');
    
    // Peminjaman (Transaksi - Ajukan & Riwayat)
    $routes->get('peminjaman', 'Peminjam\Peminjaman::index'); // Riwayat peminjaman
    $routes->get('peminjaman/create', 'Peminjam\Peminjaman::create'); // Form ajukan
    $routes->get('peminjaman/remove/(:num)', 'Peminjam\Peminjaman::remove/$1'); // Hapus item keranjang
    $routes->post('peminjaman/store', 'Peminjam\Peminjaman::store'); // Submit pengajuan
    $routes->get('peminjaman/detail/(:num)', 'Peminjam\Peminjaman::detail/$1'); // Detail peminjaman
    $routes->post('peminjaman/cancel/(:num)', 'Peminjam\Peminjaman::cancel/$1'); // Cancel peminjaman
    $routes->get('invoice/(:num)', 'Peminjam\Peminjaman::invoice/$1'); // Invoice peminjaman
    
    // Pengembalian (opsional - jika ada halaman khusus)
    $routes->get('pengembalian', 'Peminjam\Pengembalian::index');
});
