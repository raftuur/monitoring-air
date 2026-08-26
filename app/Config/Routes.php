<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// =========================
// WEB ROUTES
// =========================
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/monitoring', 'Monitoring::index');
$routes->get('/control', 'Control::index');
$routes->get('/setting', 'Setting::index');
$routes->post('/setting/password', 'Setting::changePassword');

// =========================
// API ROUTES
// =========================
$routes->get('/api/latest', 'Api::latest');

// Monitoring API
$routes->get('/api/monitoring', 'Api\Monitoring::index');

// Sensor API
$routes->get('/api/sensor', 'Api\Sensor::index');  // <-- Tambahan
$routes->post('/api/sensor', 'Api\Sensor::store');

// Control API
$routes->get('/api/control', 'Api\Control::index');
$routes->post('/api/control', 'Api\Control::update');

// Setting API
$routes->post('/api/setting', 'Api\Setting::update');