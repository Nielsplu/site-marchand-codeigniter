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
    $routes->get('dashboard', 'Dashboard::index');

    $routes->group('commandes', function ($routes) {
        $routes->get('/', 'Commandes::index'); 
        $routes->get('detail/(:num)', 'Commandes::detail/$1');
    });

    $routes->group('categories', function ($routes) {
        $routes->get('/', 'Categories::index');
        $routes->get('ajouter', 'Categories::new');
        $routes->post('sauvegarder', 'Categories::update');
        $routes->get('editer/(:num)', 'Categories::edit/$1');
        $routes->get('supprimer/(:num)', 'Categories::delete/$1');
    });

    $routes->group('produits', function ($routes) {
        $routes->get('/', 'Produits::index');
        $routes->get('valider/(:num)', 'Produits::approve/$1');
        $routes->match(['GET', 'POST'], 'refuser/(:num)', 'Produits::reject/$1');
        $routes->get('supprimer/(:num)', 'Produits::delete/$1');
    });

   $routes->group('utilisateurs', function ($routes) {
        $routes->get('/', 'Utilisateurs::index');
        $routes->get('approveSeller/(:num)', 'Utilisateurs::approveSeller/$1'); 
        $routes->match(['GET', 'POST'], 'refuseSeller/(:num)', 'Utilisateurs::refuseSeller/$1');
        $routes->get('supprimer/(:num)', 'Utilisateurs::delete/$1');
    });

    $routes->group('avis', function ($routes) {
        $routes->get('/', 'Avis::index');
        $routes->get('statut/(:num)/(:segment)', 'Avis::changeStatus/$1/$2');
        $routes->get('supprimer/(:num)', 'Avis::delete/$1');
    });
});

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}