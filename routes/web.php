<?php declare(strict_types=1);

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');
$router->post('/language', 'LanguageController@change');

$router->get('/', 'HomeController@index');

/*
 * User Management, all the six controllers require the ADMIN role.
 */
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users', 'UserController@store');

$router->get('/users/:id/edit', 'UserController@edit');
$router->post('/users/:id/update', 'UserController@update');
$router->post('/users/:id/deactivate', 'UserController@deactivate');

// =====================================================
// ORDERS
// =====================================================

$router->get('/orders', 'OrderController@index');

$router->get('/orders/create', 'OrderController@create');
$router->post('/orders', 'OrderController@store');

$router->get('/orders/:id', 'OrderController@show');
$router->get('/orders/:id/edit', 'OrderController@edit');
$router->post('/orders/:id/update', 'OrderController@update');

$router->get(
    '/orders/customer/:id/contacts',
    'OrderController@contacts'
);

/*
 * RBAC verification route:
 * Only users whose roles.role_code is ADMIN can access this route.
 * Keep this route temporarily for testing the authorization guard.
 */
$router->get('/admin-access-test', 'HomeController@adminAccessTest');
