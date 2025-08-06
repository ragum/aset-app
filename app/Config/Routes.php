<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('aset', 'Aset::index');
$routes->get('aset/create', 'Aset::create');
$routes->post('aset/store', 'Aset::store');
$routes->get('aset/edit/(:segment)', 'Aset::edit/$1');
$routes->post('aset/update/(:segment)', 'Aset::update/$1');
$routes->post('aset/delete/(:segment)', 'Aset::delete/$1');
$routes->get('aset/import', 'Aset::importForm');
$routes->post('aset/import', 'Aset::import');
$routes->get('aset/export', 'Aset::export');
