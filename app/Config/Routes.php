<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Panggil Controller Dashboard untuk halaman utama
$routes->get('/', 'Dashboard::index');

// Rute untuk halaman lainnya
$routes->get('dashboard', 'Dashboard::index');
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('matkul', 'MatKul::index');
$routes->get('dosen', 'Dosen::index');
