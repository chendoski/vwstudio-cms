<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/** @var RouteCollection $routes */
$routes = Services::routes();


$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

//require APPPATH . 'Modules/EmailTemplates/Config/Routes.php';
require APPPATH . 'Modules/Trades/Config/Routes.php';

service('moduleLoader')->registerRoutes($routes);


$routes->get('/', 'Pages::index');

// Public Blog (required structure)
$routes->get('blog', 'Blog::index');
$routes->get('blog/page/(:num)', 'Blog::index/$1');

// Category listing (NO "category/" prefix — required)
$routes->get('blog/(:segment)', 'Blog::category/$1');
$routes->get('blog/(:segment)/page/(:num)', 'Blog::category/$1/$2');

// Search (must be prefixed so it doesn't collide with category slugs)
$routes->get('blog/search/(:any)', 'Blog::search/$1');
$routes->get('blog/search/(:any)/page/(:num)', 'Blog::search/$1/$2');

// post detail moved to /post/{slug} to avoid collisions
$routes->get('post/(:segment)', 'Blog::show/$1');
// Installer
$routes->get('install', 'Install::index');
$routes->match(['get','post'], 'install/run', 'Install::run');

// Admin Auth
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::attempt');
$routes->get('admin/logout', 'Admin\Auth::logout');

// Admin Password Reset
$routes->get('admin/forgot', 'Admin\Auth::forgot');
$routes->post('admin/forgot', 'Admin\Auth::sendReset');
$routes->get('admin/reset/(:segment)', 'Admin\Auth::reset/$1');
$routes->post('admin/reset/(:segment)', 'Admin\Auth::doReset/$1');

// Admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], static function($routes) {
    $routes->get('/', 'Dashboard::index');

    // Content / Structure / Settings / Addons (scaffolded for now)
    $routes->get('content', 'Content::index');
    $routes->get('content/files', 'Files::index');
    $routes->get('content/files/resolve', 'Files::resolve');
    $routes->get('content/files/folder/(:num)', 'Files::folder/$1');
    $routes->post('content/files/folder', 'Files::createFolder');
    $routes->post('content/files/folder/delete/(:num)', 'Files::deleteFolder/$1');
    $routes->post('content/files/upload', 'Files::upload');
    $routes->get('content/files/edit/(:num)', 'Files::edit/$1');
    $routes->post('content/files/edit/(:num)', 'Files::update/$1');
    $routes->post('content/files/delete/(:num)', 'Files::delete/$1');
    $routes->post('content/files/reorder', 'Files::reorder');
    $routes->get('content/files/raw/(:num)', 'Files::raw/$1');
    $routes->get('content/files/thumb/(:num)', 'Files::thumb/$1');
    $routes->get('content/files/search', 'Files::search');

    $routes->get('structure', 'Structure::index');
    $routes->get('structure/sitemap', 'SitemapAdmin::index');
    $routes->post('structure/sitemap/build', 'SitemapAdmin::build');

    $routes->get('settings', 'Settings::index');
    $routes->post('settings', 'Settings::update');

    $routes->get('settings/variables', 'Variables::index');
    $routes->get('settings/variables/new', 'Variables::new');
    $routes->post('settings/variables/create', 'Variables::create');
    $routes->get('settings/variables/(:num)/edit', 'Variables::edit/$1');
    $routes->post('settings/variables/(:num)/update', 'Variables::update/$1');
    $routes->post('settings/variables/(:num)/delete', 'Variables::delete/$1');

    $routes->get('addons', 'Addons::index');
    $routes->get('addons/themes', 'Themes::index');
    $routes->get('addons/themes/(:segment)', 'Themes::show/$1');
    $routes->post('addons/themes/(:segment)', 'Themes::update/$1');
    $routes->post('addons/themes/(:segment)/activate', 'Themes::activate/$1');

    // Profile
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');

    // Users & Groups
    $routes->get('users', 'Users::index');
    $routes->get('users/new', 'Users::new');
    $routes->post('users/create', 'Users::create');
    $routes->get('users/(:num)/edit', 'Users::edit/$1');
    $routes->post('users/(:num)/update', 'Users::update/$1');

    $routes->get('users/groups', 'Groups::index');
    $routes->get('users/groups/new', 'Groups::new');
    $routes->post('users/groups/create', 'Groups::create');
    $routes->get('users/groups/(:num)/edit', 'Groups::edit/$1');
    $routes->post('users/groups/(:num)/update', 'Groups::update/$1');

    // Data (Streams + Entries)
    $routes->group('data', static function($routes) {
        $routes->get('/', 'Streams::index');
        $routes->get('streams', 'Streams::index');
        $routes->get('streams/new', 'Streams::new');
        $routes->post('streams/create', 'Streams::create');

        $routes->get('streams/(:segment)', 'Streams::show/$1');
        $routes->get('streams/(:segment)/fields', 'Streams::fields/$1');
        $routes->post('streams/(:segment)/fields/assign', 'Streams::addField/$1');
        $routes->post('streams/(:segment)/fields/create-field', 'Streams::createField/$1');
        $routes->post('streams/(:segment)/fields/(:num)/remove', 'Streams::removeField/$1/$2');

        $routes->get('streams/(:segment)/entries', 'Entries::index/$1');
        $routes->get('streams/(:segment)/entries/new', 'Entries::new/$1');
        $routes->post('streams/(:segment)/entries/create', 'Entries::create/$1');

        $routes->get('streams/(:segment)/entries/(:num)/edit', 'Entries::edit/$1/$2');
        $routes->post('streams/(:segment)/entries/(:num)/update', 'Entries::update/$1/$2');
        $routes->post('streams/(:segment)/entries/(:num)/delete', 'Entries::delete/$1/$2');


    });

    // BLOG
    $routes->group('content/blog', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->get('/', 'Blog::posts');
        $routes->get('posts', 'Blog::posts');
        $routes->get('posts/list', 'Blog::postsList'); // AJAX

        $routes->get('new', 'Blog::form');
        $routes->post('create', 'Blog::create');

        $routes->get('edit/(:num)', 'Blog::form/$1');
        $routes->post('edit/(:num)', 'Blog::update/$1');

        $routes->post('delete/(:num)', 'Blog::delete/$1');

        $routes->get('categories', 'Blog::categories');
        $routes->post('categories/create', 'Blog::categoryCreate');
        $routes->post('categories/update/(:num)', 'Blog::categoryUpdate/$1');
        $routes->post('categories/delete/(:num)', 'Blog::categoryDelete/$1');
        $routes->post('categories/reorder', 'Blog::categoryReorder');

        $routes->get('custom-fields', 'Blog::customFields');
        $routes->post('custom-fields/create', 'Blog::customFieldCreate');
        $routes->post('custom-fields/assign', 'Blog::customFieldAssign');
        $routes->post('custom-fields/unassign/(:num)', 'Blog::customFieldUnassign/$1');

    });



    $routes->group('content', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
        // Pages (legacy PyroCMS)
        $routes->get('pages', 'Pages::index');
        $routes->get('pages/new', 'Pages::new');
        $routes->post('pages/create', 'Pages::create');
        $routes->get('pages/edit/(:num)', 'Pages::edit/$1');
        $routes->post('pages/update/(:num)', 'Pages::update/$1');
        $routes->post('pages/delete/(:num)', 'Pages::delete/$1');
        $routes->get('pages/duplicate/(:num)', 'Pages::duplicate/$1');

        $routes->get('page-types', 'Pagetypes::index');
        $routes->get('page-types/create', 'Pagetypes::create');
        $routes->post('page-types/store', 'Pagetypes::store');
        $routes->get('page-types/edit/(:num)', 'Pagetypes::edit/$1');
        $routes->post('page-types/update/(:num)', 'Pagetypes::update/$1');
    });

    $routes->group('structure', ['namespace' => 'App\Modules\Navigation\Controllers\Admin'], function ($routes) {

        $routes->get('navigation', 'NavigationGroups::index');
        $routes->get('navigation/create', 'NavigationGroups::create');
        $routes->post('navigation/store', 'NavigationGroups::store');

        $routes->get('navigation/(:num)/links', 'NavigationLinks::index/$1');
        $routes->get('navigation/(:num)/links/create', 'NavigationLinks::create/$1');
        $routes->post('navigation/(:num)/links/store', 'NavigationLinks::store/$1');

        $routes->get('navigation/(:num)/links/edit/(:num)', 'NavigationLinks::edit/$1/$2');
        $routes->post('navigation/(:num)/links/update/(:num)', 'NavigationLinks::update/$1/$2');

        $routes->post('navigation/(:num)/links/delete/(:num)', 'NavigationLinks::delete/$1/$2');
        $routes->post('navigation/(:num)/links/reorder', 'NavigationLinks::reorder/$1');

    });

});

// Legacy PyroCMS Pages catch-all (place LAST)
$routes->get('(:any)', 'Pages::view/$1');
