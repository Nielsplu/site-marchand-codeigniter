<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

//Publique
$routes->get('/', 'Home::index');

$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::attemptRegister');
    $routes->get('logout', 'Auth::logout');
});

//Admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    
    $routes->get('/', 'Dashboard::index');
<<<<<<< Updated upstream
=======

    $routes->resource('orders', ['only' => ['index', 'show']]);

    $routes->resource('categories');

    $routes->resource('products', ['only' => ['index', 'delete']]);
    $routes->get('products/approve/(:num)', 'Products::approve/$1');
    $routes->match(['GET', 'POST'], 'products/reject/(:num)', 'Products::reject/$1');
    
    $routes->resource('users', ['only' => ['index', 'delete']]);
    $routes->get('users/approve/(:num)', 'Users::approveSeller/$1'); 
    $routes->match(['GET', 'POST'], 'users/reject/(:num)', 'Users::rejectSeller/$1');

    $routes->resource('reviews', ['only' => ['index', 'delete']]);
    $routes->get('reviews/status/(:num)/(:segment)', 'Reviews::changeStatus/$1/$2');
});

// Client
$routes->group('client', ['namespace' => 'App\Controllers\Client'], function ($routes) {

    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->group('profile', function($routes) {
        $routes->get('/', 'Profile::index');
        $routes->post('update', 'Profile::update');
    });

    $routes->get('addresses/(:num)/delete', 'Addresses::delete/$1');
    $routes->resource('addresses');

    $routes->resource('orders', ['only' => ['index', 'show']]);
    
    $routes->group('reviews', function($routes) {
        $routes->get('/', 'Reviews::index');
        $routes->get('create/(:num)', 'Reviews::create/$1');
        $routes->post('save', 'Reviews::store');
    });
});

// Seller
$routes->group('seller', ['namespace' => 'App\Controllers\Seller'], function ($routes) {
    
    $routes->get('/', 'Dashboard::index');
>>>>>>> Stashed changes
    $routes->get('dashboard', 'Dashboard::index');

    $routes->group('orders', function ($routes) {
        $routes->get('/', 'Orders::index'); 
        $routes->get('detail/(:num)', 'Orders::detail/$1');
    });

    $routes->group('categories', function ($routes) {
        $routes->get('/', 'Categories::index');
        $routes->get('create', 'Categories::new');
        $routes->post('save', 'Categories::save');
        $routes->get('edit/(:num)', 'Categories::edit/$1');
        $routes->get('delete/(:num)', 'Categories::delete/$1');
    });

    $routes->group('products', function ($routes) {
        $routes->get('/', 'Products::index');
        $routes->get('approve/(:num)', 'Products::approve/$1');
        $routes->match(['GET', 'POST'], 'reject/(:num)', 'Products::reject/$1');
        $routes->get('delete/(:num)', 'Products::delete/$1');
    });

   $routes->group('users', function ($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('approveSeller/(:num)', 'Users::approveSeller/$1'); 
        $routes->match(['GET', 'POST'], 'refuseSeller/(:num)', 'Users::refuseSeller/$1');
        $routes->get('delete/(:num)', 'Users::delete/$1');
    });

    $routes->group('reviews', function ($routes) {
        $routes->get('/', 'Reviews::index');
        $routes->get('status/(:num)/(:segment)', 'Reviews::changeStatus/$1/$2');
        $routes->get('delete/(:num)', 'Reviews::delete/$1');
    });
});

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}