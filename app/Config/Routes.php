<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Route Mahasiswa
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/getData', 'Mahasiswa::getData');

$routes->post('mahasiswa/save', 'Mahasiswa::save');
$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->post('mahasiswa/delete/(:num)', 'Mahasiswa::delete/$1');