<?php

/** @var \CodeIgniter\Router\RouteCollection $routes */

$routes->group('admin/content/forms', ['namespace' => 'App\\Modules\\Forms\\Controllers\\Admin', 'filter' => 'adminauth'], static function ($routes) {
    $routes->get('/', 'FormsController::index');
    $routes->get('new', 'FormsController::new');
    $routes->post('create', 'FormsController::create');
    $routes->get('(:num)/edit', 'FormsController::edit/$1');
    $routes->post('update/(:num)', 'FormsController::update/$1');
    $routes->post('(:num)/delete', 'FormsController::delete/$1');

    $routes->get('(:num)/fields', 'FormsController::fields/$1');
    $routes->post('(:num)/fields/create', 'FormsController::createField/$1');
    $routes->post('(:num)/fields/(:num)/update', 'FormsController::updateField/$1/$2');
    $routes->post('(:num)/fields/(:num)/delete', 'FormsController::deleteField/$1/$2');
});

$routes->group('forms', ['namespace' => 'App\\Modules\\Forms\\Controllers'], static function ($routes) {
    $routes->get('(:segment)', 'PublicFormsController::show/$1');
    $routes->post('(:segment)/submit', 'PublicFormsController::submit/$1');
});
