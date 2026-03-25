<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/test', 'Test::index');
$routes->get('/pelamar', 'Pelamar::index');
$routes->get('/pelamar/tambah', 'Pelamar::tambah');
$routes->post('/pelamar/simpan', 'Pelamar::simpan');
$routes->get('/pelamar/edit/(:num)', 'Pelamar::edit/$1');
$routes->post('/pelamar/update/(:num)', 'Pelamar::update/$1');
$routes->get('/pelamar/hapus/(:num)', 'Pelamar::hapus/$1');