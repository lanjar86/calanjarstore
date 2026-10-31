<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Daftar URL Calanjar Store.
 * @var RouteCollection $routes
 */

// ================= HALAMAN PUBLIK =================
$routes->get('/', 'Beranda::index');

$routes->get('aplikasi-premium', 'AplikasiPremium::index');
$routes->get('aplikasi-premium/(:num)', 'AplikasiPremium::detail/$1');

$routes->get('akun-game', 'AkunGame::index');
$routes->get('akun-game/(:num)', 'AkunGame::detail/$1');

$routes->get('convert-saldo', 'ConvertSaldo::index');
$routes->get('jasa-balikin-akun', 'JasaBalikin::index');

$routes->get('cara-order', 'Halaman::caraOrder');
$routes->get('testimoni', 'Halaman::testimoni');
$routes->get('faq', 'Halaman::faq');
$routes->get('garansi', 'Halaman::garansi');
$routes->get('kontak', 'Halaman::kontak');

// Order lewat WhatsApp (Convert Saldo & Jasa Balikin Akun)
$routes->get('order/(:segment)/(:num)', 'Order::index/$1/$2');

// Pemesanan + pembayaran QRIS (Aplikasi Premium & Akun Game)
$routes->get('pesan/selesai', 'Pesan::selesai');
$routes->get('pesan/(:segment)/(:num)', 'Pesan::form/$1/$2');
$routes->post('pesan/(:segment)/(:num)', 'Pesan::kirim/$1/$2');

// ================= ADMIN =================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::masuk');
    $routes->get('logout', 'Auth::logout');

    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('aplikasi-premium', 'AplikasiPremium::index');
    $routes->get('aplikasi-premium/edit/(:num)', 'AplikasiPremium::edit/$1');
    $routes->post('aplikasi-premium/simpan', 'AplikasiPremium::simpan');
    $routes->post('aplikasi-premium/hapus/(:num)', 'AplikasiPremium::hapus/$1');

    $routes->get('akun-game', 'AkunGame::index');
    $routes->get('akun-game/edit/(:num)', 'AkunGame::edit/$1');
    $routes->post('akun-game/simpan', 'AkunGame::simpan');
    $routes->post('akun-game/hapus/(:num)', 'AkunGame::hapus/$1');

    $routes->get('convert-saldo', 'ConvertSaldo::index');
    $routes->post('convert-saldo/simpan', 'ConvertSaldo::simpan');

    $routes->get('jasa-balikin', 'JasaBalikin::index');
    $routes->post('jasa-balikin/simpan', 'JasaBalikin::simpan');

    $routes->get('pesanan', 'Pesanan::index');
    $routes->post('pesanan/status', 'Pesanan::status');
    $routes->post('pesanan/hapus/(:num)', 'Pesanan::hapus/$1');

    $routes->get('bukti/(:num)', 'Bukti::lihat/$1');

    $routes->get('tes-telegram', 'TesTelegram::index');
    $routes->post('tes-telegram', 'TesTelegram::index');
});
