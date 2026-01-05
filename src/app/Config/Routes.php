<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('products', ['namespace' => 'App\Controllers\Products'], function($routes){
    $routes->get('/', 'CatalogueController::index');
});