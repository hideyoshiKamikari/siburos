<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/pelanggan', 'Pelanggan::index');
$routes->get('/pelanggan/create', 'Pelanggan::create');
$routes->post('/pelanggan/store', 'Pelanggan::store');
$routes->get('/pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
$routes->post('/pelanggan/update/(:num)', 'Pelanggan::update/$1');
$routes->get('/pelanggan/delete/(:num)', 'Pelanggan::delete/$1');

$routes->get('/stok_telur', 'StokTelur::index');
$routes->get('/stok_telur/create', 'StokTelur::create');
$routes->post('/stok_telur/store', 'StokTelur::store');
$routes->get('/stok_telur/edit/(:segment)', 'StokTelur::edit/$1');
$routes->post('/stok_telur/update/(:segment)', 'StokTelur::update/$1');
$routes->get('/stok_telur/delete/(:segment)', 'StokTelur::delete/$1');

// ===== ROUTES: PENJUALAN =====
$routes->get('/penjualan', 'Penjualan::index');
$routes->get('/penjualan/create', 'Penjualan::create');
$routes->post('/penjualan/store', 'Penjualan::store');
$routes->get('/penjualan/edit/(:num)', 'Penjualan::edit/$1');
$routes->post('/penjualan/update/(:num)', 'Penjualan::update/$1');
$routes->get('/penjualan/delete/(:num)', 'Penjualan::delete/$1');
$routes->get('penjualan/invoicePdf/(:num)', 'Penjualan::invoicePdf/$1');

// app/Config/Routes.php
$routes->get('/dashboard', 'Dashboard::index');

$routes->get('/laporan', 'Laporan::index');
$routes->post('/laporan', 'Laporan::filter');
$routes->post('/laporan/pdf', 'Laporan::exportPdf');