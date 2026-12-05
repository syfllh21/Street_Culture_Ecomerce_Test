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
$routes->get('product/(:num)', 'Home::detail/$1');
$routes->get('detail/(:num)', 'Home::detail/$1');
$routes->get('home/bundle_detail/(:num)', 'Home::bundle_detail/$1');
$routes->get('bundle/(:num)', 'Home::bundle_detail/$1');
$routes->get('website/bundle/detail/(:num)', 'Home::bundle_detail/$1');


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
    $routes->get('cart/remove/(:num)', 'DashboardController::removeFromCart/$1');

    // --- FITUR CHECKOUT ---
    $routes->match(['get', 'post'], 'checkout', 'DashboardController::checkout');
    $routes->post('proses_pesanan', 'DashboardController::proses_pesanan');

    // --- FITUR LAINNYA ---
    $routes->get('riwayat', 'DashboardController::riwayat');
    $routes->get('lacak', 'DashboardController::lacak');
    $routes->get('lihat_resi/(:num)', 'DashboardController::lihat_resi/$1');
    $routes->post('upload_bukti/(:num)', 'DashboardController::upload_bukti/$1');
    $routes->get('ulasan', 'DashboardController::ulasan');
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
    $routes->get('user/edit/(:num)', 'UserController::edit/$1');

    // PRODUK
    $routes->get('produk', 'ProdukController::index');
    $routes->get('produk/getData', 'ProdukController::getData');
    $routes->post('produk/store', 'ProdukController::store');
    $routes->get('produk/edit/(:num)', 'ProdukController::edit/$1');
    $routes->post('produk/update', 'ProdukController::update');
    $routes->post('produk/delete', 'ProdukController::delete');
    $routes->get('produk/getAllList', 'ProdukController::getAllList');
    $routes->get('produk/getExistingBundles/(:num)', 'ProdukController::getExistingBundles/$1');
    $routes->post('produk/saveBundle', 'ProdukController::saveBundle');

    // KATEGORI
    $routes->get('kategori', 'KategoriController::index');
    $routes->get('kategori/create', 'KategoriController::create');
    $routes->post('kategori/store', 'KategoriController::store');
    $routes->get('kategori/edit/(:num)', 'KategoriController::edit/$1');
    $routes->post('kategori/update/(:num)', 'KategoriController::update/$1');
    $routes->get('kategori/delete/(:num)', 'KategoriController::delete/$1');

    // PESANAN
    $routes->get('pesanan', 'PesananController::index');
    $routes->get('pesanan/getData', 'PesananController::getData');
    $routes->get('pesanan/detail/(:num)', 'PesananController::detail/$1');
    $routes->post('pesanan/store', 'PesananController::store');
    $routes->post('pesanan/delete', 'PesananController::delete');
    $routes->post('pesanan/updateStatus', 'PesananController::updateStatus');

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