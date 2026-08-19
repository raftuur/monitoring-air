<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Auth::index');

$routes->get('/login', 'Auth::index');

$routes->post('/login', 'Auth::login');

$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Dashboard::index');

$routes->get('monitoring', 'Monitoring::index');

$routes->get('control', 'Control::index');

$routes->get('setting', 'Setting::index');

// =========================
// API ROUTES
// =========================
$routes->get('api/latest', 'Api::latest');

$routes->get('api/monitoring', 'Api\Monitoring::index');

$routes->post('api/sensor', 'Api\Sensor::store');

$routes->get('api/control', 'Api\Control::index');

$routes->post('api/control', 'Api\Control::update');

$routes->post('api/setting', 'Api\Setting::update');

$routes->post('setting/password', 'Setting::changePassword');