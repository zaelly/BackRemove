<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'ImageController::index');
$routes->post('remover-fundo', 'ImageController::remover');
$routes->get('login', 'LoginController::Index');