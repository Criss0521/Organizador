<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index', ['filter' => 'auth']);

$routes->get('login', 'Auth::index');
$routes->get('registro', 'Auth::formRegistro');
$routes->post('auth/registro', 'Auth::registro');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('progreso', 'Items::progreso');

$routes->group('items', ['filter' => 'auth'], function ($routes) {
    $routes->get('listar', 'Items::listar');
    $routes->post('crear', 'Items::crear');
    $routes->post('editar/(:num)', 'Items::editar/$1');
    $routes->post('completar/(:num)', 'Items::completar/$1');
    $routes->post('eliminar/(:num)', 'Items::eliminar/$1');
});

$routes->get('calendario', 'Calendario::index', ['filter' => 'auth']);
$routes->get('historial', 'Historial::index', ['filter' => 'auth']);