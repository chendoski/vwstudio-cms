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

require APPPATH . 'Modules/EmailTemplates/Config/Routes.php';
require APPPATH . 'Modules/Trades/Config/Routes.php';


$routes->GET('/', 'Pages::index');

// Public Blog (required structure)
$routes->GET('blog', 'Blog::index');
$routes->GET('blog/page/(:num)', 'Blog::index/$1');

// Category listing (NO "category/" prefix — required)
$routes->GET('blog/(:segment)', 'Blog::category/$1');
$routes->GET('blog/(:segment)/page/(:num)', 'Blog::category/$1/$2');

// Search (must be prefixed so it doesn't collide with category slugs)
$routes->GET('blog/search/(:any)', 'Blog::search/$1');
$routes->GET('blog/search/(:any)/page/(:num)', 'Blog::search/$1/$2');

// Post detail moved to /post/{slug} to avoid collisions
$routes->GET('post/(:segment)', 'Blog::show/$1');
// Installer
$routes->GET('install', 'Install::index');
$routes->match(['GET','post'], 'install/run', 'Install::run');

// Admin Auth
$routes->GET('admin/login', 'Admin\Auth::login');
$routes->POST('admin/login', 'Admin\Auth::attempt');
$routes->GET('admin/logout', 'Admin\Auth::logout');

// Admin Password Reset
$routes->GET('admin/forgot', 'Admin\Auth::forgot');
$routes->POST('admin/forgot', 'Admin\Auth::sendReset');
$routes->GET('admin/reset/(:segment)', 'Admin\Auth::reset/$1');
$routes->POST('admin/reset/(:segment)', 'Admin\Auth::doReset/$1');

// Admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], static function($routes) {
    $routes->GET('/', 'Dashboard::index');

    // Content / Structure / Settings / Addons (scaffolded for now)
    $routes->GET('content', 'Content::index');
    $routes->GET('content/files', 'Files::index');
    $routes->GET('content/files/resolve', 'Files::resolve');
    $routes->GET('content/files/folder/(:num)', 'Files::folder/$1');
    $routes->POST('content/files/folder', 'Files::createFolder');
    $routes->POST('content/files/folder/delete/(:num)', 'Files::deleteFolder/$1');
    $routes->POST('content/files/upload', 'Files::upload');
    $routes->GET('content/files/edit/(:num)', 'Files::edit/$1');
    $routes->POST('content/files/edit/(:num)', 'Files::update/$1');
    $routes->POST('content/files/delete/(:num)', 'Files::delete/$1');
    $routes->POST('content/files/reorder', 'Files::reorder');
    $routes->GET('content/files/raw/(:num)', 'Files::raw/$1');
    $routes->GET('content/files/thumb/(:num)', 'Files::thumb/$1');
    $routes->GET('content/files/search', 'Files::search');
    //$routes->get('structure', 'Structure::index');
    $routes->GET('settings', 'Settings::index');
    $routes->GET('addons', 'Addons::index');

    // Profile
    $routes->GET('profile', 'Profile::index');
    $routes->POST('profile/update', 'Profile::update');

    // Users & Groups
    $routes->GET('users', 'Users::index');
    $routes->GET('users/new', 'Users::new');
    $routes->POST('users/create', 'Users::create');
    $routes->GET('users/(:num)/edit', 'Users::edit/$1');
    $routes->POST('users/(:num)/update', 'Users::update/$1');

    $routes->GET('users/groups', 'Groups::index');
    $routes->GET('users/groups/new', 'Groups::new');
    $routes->POST('users/groups/create', 'Groups::create');
    $routes->GET('users/groups/(:num)/edit', 'Groups::edit/$1');
    $routes->POST('users/groups/(:num)/update', 'Groups::update/$1');

    // Data (Streams + Entries)
    $routes->group('data', static function($routes) {
        $routes->GET('/', 'Streams::index');
        $routes->GET('streams', 'Streams::index');
        $routes->GET('streams/new', 'Streams::new');
        $routes->POST('streams/create', 'Streams::create');

        $routes->GET('streams/(:segment)', 'Streams::show/$1');
        $routes->GET('streams/(:segment)/fields', 'Streams::fields/$1');
        $routes->POST('streams/(:segment)/fields/assign', 'Streams::addField/$1');
        $routes->POST('streams/(:segment)/fields/create-field', 'Streams::createField/$1');

        $routes->GET('streams/(:segment)/entries', 'Entries::index/$1');
        $routes->GET('streams/(:segment)/entries/new', 'Entries::new/$1');
        $routes->POST('streams/(:segment)/entries/create', 'Entries::create/$1');

        $routes->GET('streams/(:segment)/entries/(:num)/edit', 'Entries::edit/$1/$2');
        $routes->POST('streams/(:segment)/entries/(:num)/update', 'Entries::update/$1/$2');
        $routes->POST('streams/(:segment)/entries/(:num)/delete', 'Entries::delete/$1/$2');
    });

    // BLOG
    $routes->group('content/blog', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->GET('/', 'Blog::posts');
        $routes->GET('posts', 'Blog::posts');
        $routes->GET('posts/list', 'Blog::postsList'); // AJAX

        $routes->GET('new', 'Blog::form');
        $routes->POST('create', 'Blog::create');

        $routes->GET('edit/(:num)', 'Blog::form/$1');
        $routes->POST('edit/(:num)', 'Blog::update/$1');

        $routes->POST('delete/(:num)', 'Blog::delete/$1');

        $routes->GET('categories', 'Blog::categories');
        $routes->POST('categories/create', 'Blog::categoryCreate');
        $routes->POST('categories/update/(:num)', 'Blog::categoryUpdate/$1');
        $routes->POST('categories/delete/(:num)', 'Blog::categoryDelete/$1');
        $routes->POST('categories/reorder', 'Blog::categoryReorder');

        $routes->GET('custom-fields', 'Blog::customFields');
        $routes->POST('custom-fields/create', 'Blog::customFieldCreate');
        $routes->POST('custom-fields/assign', 'Blog::customFieldAssign');
        $routes->POST('custom-fields/unassign/(:num)', 'Blog::customFieldUnassign/$1');

    });

    // Pages (legacy PyroCMS)
    $routes->GET('pages', 'Pages::index');
    $routes->GET('pages/new', 'Pages::new');
    $routes->POST('pages/create', 'Pages::create');
    $routes->GET('pages/edit/(:num)', 'Pages::edit/$1');
    $routes->POST('pages/update/(:num)', 'Pages::update/$1');
    $routes->POST('pages/delete/(:num)', 'Pages::delete/$1');
    $routes->GET('pages/duplicate/(:num)', 'Pages::duplicate/$1');

    $routes->group('content', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
        $routes->GET('page-types', 'PageTypes::index');
        $routes->GET('page-types/create', 'PageTypes::create');
        $routes->POST('page-types/store', 'PageTypes::store');
        $routes->GET('page-types/edit/(:num)', 'PageTypes::edit/$1');
        $routes->POST('page-types/update/(:num)', 'PageTypes::update/$1');
    });

    $routes->group('structure', ['namespace' => 'App\Modules\Navigation\Controllers\Admin'], function ($routes) {

        $routes->GET('navigation', 'NavigationGroups::index');
        $routes->GET('navigation/create', 'NavigationGroups::create');
        $routes->POST('navigation/store', 'NavigationGroups::store');

        $routes->GET('navigation/(:num)/links', 'NavigationLinks::index/$1');
        $routes->GET('navigation/(:num)/links/create', 'NavigationLinks::create/$1');
        $routes->POST('navigation/(:num)/links/store', 'NavigationLinks::store/$1');

        $routes->GET('navigation/(:num)/links/edit/(:num)', 'NavigationLinks::edit/$1/$2');
        $routes->POST('navigation/(:num)/links/update/(:num)', 'NavigationLinks::update/$1/$2');

        $routes->POST('navigation/(:num)/links/delete/(:num)', 'NavigationLinks::delete/$1/$2');
        $routes->POST('navigation/(:num)/links/reorder', 'NavigationLinks::reorder/$1');

    });

});

// Legacy PyroCMS Pages catch-all (place LAST)
$routes->GET('(:any)', 'Pages::view/$1');
