<?php

/**
 * Email Templates admin routes.
 *
 * Mount these in your main Routes.php (or module loader) so legacy URLs remain:
 *   /admin/templates
 */

$routes->group('admin/structure/templates', ['namespace' => 'App\\Modules\\EmailTemplates\\Controllers\\Admin'], static function ($routes) {
    $routes->get('/', 'EmailTemplatesController::index');
    $routes->match(['get', 'post'], 'create', 'EmailTemplatesController::create');
    $routes->match(['get', 'post'], 'edit/(:num)', 'EmailTemplatesController::edit/$1');
    $routes->post('delete/(:num)', 'EmailTemplatesController::delete/$1');
    $routes->get('preview/(:num)', 'EmailTemplatesController::preview/$1');
    $routes->match(['get', 'post'], 'copy/(:num)', 'EmailTemplatesController::copy/$1');
});
