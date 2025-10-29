<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// AUTH

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attempt');
$routes->get('/logout', 'Auth::logout');

// POS (wajib login)
// group yang sudah difilter auth
$routes->group('', ['filter' => 'auth'], static function($routes) {
    $routes->get('/pos', 'POS::index');
    $routes->post('/pos/add', 'POS::addItem');
    $routes->post('/pos/qty', 'POS::updateQty');
    $routes->get('/pos/clear', 'POS::clearCart');
    $routes->post('/pos/save', 'POS::saveTransaction');

    // Report
    $routes->get('/report', 'Report::index');
    $routes->get('/report/detail', 'Report::detail');
    $routes->get('/report/detail/(:segment)', 'Report::detail/$1');
    $routes->get('/report/export', 'Report::exportCsv');
});




