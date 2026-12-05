<?php

use App\Controllers\Admin\DashboardController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE (GUEST / SEMUA BISA AKSES)
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
$routes->get('design', 'Home::design');

$routes->get('category/(:segment)', 'Home::category/$1');
$routes->get('catalog','Home::catalog');
$routes->get('product/(:num)', 'Home::detail/$1');
$routes->get('detail/(:num)', 'Home::detail/$1');
$routes->get('home/bundle_detail/(:num)', 'Home::bundle_detail/$1');
$routes->get('bundle/(:num)', 'Home::bundle_detail/$1');
$routes->get('website/bundle/detail/(:num)', 'Home::bundle_detail/$1');

// --- PAYMENT WEBHOOK & ORDER SUCCESS (MIDTRANS) ---
$routes->post('api/payment/notification', 'PaymentCallbackController::notification');
$routes->match(['GET', 'POST'], 'payment/finish', 'PaymentCallbackController::finish');
$routes->get('order/success/(:num)', 'Website\DashboardController::orderSuccess/$1');
$routes->post('upsell/respond', 'Website\DashboardController::respondUpsell');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

/*
|--------------------------------------------------------------------------
| USER AREA (LOGIN WAJIB - ROLE USER)
|--------------------------------------------------------------------------
*/
$routes->group('dashboard', [
    'namespace' => 'App\Controllers\Website',
    'filter' => 'auth:user'
], function ($routes) {

    $routes->get('/', 'DashboardController::index');
    $routes->get('account', 'DashboardController::account');

    // --- FITUR KERANJANG ---
    $routes->get('cart', 'DashboardController::cart');
    // Sinkronkan nama route dengan DashboardController::addToCart
    $routes->post('addToCart', 'DashboardController::addToCart');
    $routes->post('cart/updateQty', 'DashboardController::updateQty');
    $routes->get('cart/remove/(:num)', 'DashboardController::removeFromCart/$1');
    $routes->get('cart/delete/(:num)', 'DashboardController::deleteItem/$1');
    $routes->post('cart/deleteItem', 'DashboardController::deleteItem');
    $routes->post('cart/updateSize', 'DashboardController::updateSize');

    // --- FITUR CHECKOUT & PAYMENT ---
    $routes->match(['get', 'post'], 'checkout', 'DashboardController::checkout');
    $routes->post('proses_pesanan', 'DashboardController::proses_pesanan');
    $routes->get('bayar/(:num)', 'DashboardController::bayarUlang/$1');

    // --- FITUR LAINNYA ---
    $routes->get('riwayat', 'DashboardController::riwayat');
    $routes->get('riwayat_pesanan', 'DashboardController::riwayat');
    $routes->get('lacak', 'DashboardController::lacak');
    $routes->get('lihat_resi/(:num)', 'DashboardController::lihat_resi/$1');
    $routes->match(['get', 'post'], 'pesanan/selesai/(:num)', 'DashboardController::konfirmasiSelesai/$1');
    $routes->post('upload_bukti/(:num)', 'DashboardController::upload_bukti/$1');
    $routes->get('ulasan', 'DashboardController::ulasan');
    $routes->post('simpan_ulasan', 'DashboardController::simpan_ulasan');
    $routes->get('logout', 'DashboardController::logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (ROLE: ADMIN)
|--------------------------------------------------------------------------
*/
$routes->group('admin', [
    'filter' => 'auth:admin',
    'namespace' => 'App\Controllers\Admin'
], function ($routes) {

    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');

    // SETTINGS
    $routes->get('settings', 'SettingController::index');
    $routes->post('settings/updateBackground', 'SettingController::updateBackground');

    // USER
    $routes->get('user', 'UserController::index');
    $routes->get('user/getData', 'UserController::getData');
    $routes->post('user/store', 'UserController::store');
    $routes->post('user/update', 'UserController::update');
    $routes->post('user/delete', 'UserController::delete');
    $routes->post('user/delete/(:num)', 'UserController::delete/$1');
    $routes->get('user/delete/(:num)', 'UserController::delete/$1');
    $routes->get('user/edit/(:num)', 'UserController::edit/$1');

    // PRODUK
    $routes->get('produk', 'ProdukController::index');
    $routes->get('produk/getData', 'ProdukController::getData');
    $routes->post('produk/store', 'ProdukController::store');
    $routes->get('produk/edit/(:num)', 'ProdukController::edit/$1');
    $routes->post('produk/update', 'ProdukController::update');
    $routes->post('produk/delete', 'ProdukController::delete');
    $routes->post('produk/delete/(:num)', 'ProdukController::delete/$1');
    $routes->get('produk/delete/(:num)', 'ProdukController::delete/$1');
    $routes->get('produk/getAllList', 'ProdukController::getAllList');
    $routes->get('produk/getExistingBundles/(:num)', 'ProdukController::getExistingBundles/$1');
    $routes->post('produk/saveBundle', 'ProdukController::saveBundle');

    // UPSELLING CONTROL PANEL
    $routes->get('upselling', 'UpsellingController::index');
    $routes->post('upselling/save', 'UpsellingController::save');

    // KATEGORI
    $routes->get('kategori', 'KategoriController::index');
    $routes->get('kategori/getData', 'KategoriController::getData');
    $routes->post('kategori/store', 'KategoriController::store');
    $routes->get('kategori/edit/(:num)', 'KategoriController::edit/$1');
    $routes->post('kategori/update', 'KategoriController::update');
    $routes->post('kategori/update/(:num)', 'KategoriController::update/$1');
    $routes->post('kategori/delete', 'KategoriController::delete');
    $routes->get('kategori/delete/(:num)', 'KategoriController::delete/$1');

    // DISKON
    $routes->get('diskon', 'DiskonController::index');
    $routes->get('diskon/getData', 'DiskonController::getData');
    $routes->post('diskon/store', 'DiskonController::store');
    $routes->post('diskon/toggle', 'DiskonController::toggle');
    $routes->post('diskon/toggle/(:num)', 'DiskonController::toggle/$1');
    $routes->post('diskon/delete', 'DiskonController::delete');
    $routes->get('diskon/delete/(:num)', 'DiskonController::delete/$1');

    // PESANAN
    $routes->get('pesanan', 'PesananController::index');
    $routes->get('pesanan/getData', 'PesananController::getData');
    $routes->get('pesanan/detail/(:num)', 'PesananController::detail/$1');
    $routes->post('pesanan/store', 'PesananController::store');
    $routes->post('pesanan/delete', 'PesananController::delete');
    $routes->post('pesanan/delete/(:num)', 'PesananController::delete/$1');
    $routes->get('pesanan/delete/(:num)', 'PesananController::delete/$1');
    $routes->post('pesanan/updateStatus', 'PesananController::updateStatus');
    $routes->post('pesanan/syncPayment/(:num)', 'PesananController::syncPayment/$1');

    // ULASAN MODERATION
    $routes->get('ulasan', 'UlasanController::index');
    $routes->get('ulasan/getData', 'UlasanController::getData');
    $routes->post('ulasan/delete', 'UlasanController::delete');
    $routes->post('ulasan/delete/(:num)', 'UlasanController::delete/$1');
    $routes->get('ulasan/delete/(:num)', 'UlasanController::delete/$1');

    // LAPORAN
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/getData', 'LaporanController::getData');
});

/*
|--------------------------------------------------------------------------
| OWNER AREA (ROLE: OWNER)
|--------------------------------------------------------------------------
*/
$routes->group('owner', [
    'namespace' => 'App\Controllers\Owner',
    'filter' => 'auth:owner'
], function ($routes) {

    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/print', 'LaporanController::print');
});
