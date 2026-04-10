<?php
// Add to app/Config/Routes.php (inside your admin routes group)
$routes->group('admin/content', ['namespace' => 'App\\Modules\\Navigation\\Controllers\\Admin'], function ($routes) {
    $routes->get('navigation', 'NavigationGroups::index');
    $routes->get('navigation/create', 'NavigationGroups::create');
    $routes->post('navigation/store', 'NavigationGroups::store');

    // Links screen per group
    $routes->get('navigation/(:num)/links', 'NavigationLinks::index/$1');
});
