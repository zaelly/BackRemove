<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group("", function ($routes) {
    // URL, Controller e Método para as páginas estáticas
    $routes->get('login', 'LoginController::Index');
    $routes->get('about', 'AboutController::index');
    $routes->get('contact', 'ContactController::index');
    $routes->get('uploads', 'UploadsController::index');
});

$routes->post('remover-fundo', 'ImageController::remover');
