<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Root: always show the landing page
$routes->get('/', static fn () => view('landing'));

// Auth routes (public)
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);
$routes->get('rewards', 'RewardsController::index', ['filter' => 'auth']);

// Profile (login required)
$routes->group('profile', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',             'ProfileController::index');
    $routes->post('/',            'ProfileController::update');
    $routes->post('password',     'ProfileController::password');
    $routes->post('token',        'ProfileController::token');
    $routes->post('token/revoke', 'ProfileController::revokeToken');
    $routes->post('delete',       'ProfileController::delete');
    $routes->post('avatar',        'ProfileController::avatar');
    $routes->post('avatar/remove', 'ProfileController::removeAvatar');
});

// Task routes (login required)
$routes->group('tasks', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',              'TaskController::index');
    $routes->get('show/(:num)',    'TaskController::show/$1');
    $routes->get('create',         'TaskController::create');
    $routes->post('store',         'TaskController::store');
    $routes->get('edit/(:num)',    'TaskController::edit/$1');
    $routes->post('update/(:num)', 'TaskController::update/$1');
    $routes->post('status/(:num)', 'TaskController::status/$1'); // quick status change
    $routes->post('delete/(:num)', 'TaskController::delete/$1'); // POST!
});

// REST API routes
$routes->post('api/login', 'Api\AuthApiController::login'); // public: returns the Bearer token

$routes->group('api', ['filter' => 'apiauth'], function ($routes) {
    $routes->post('logout', 'Api\AuthApiController::logout');
    $routes->post('tasks/email', 'Api\TaskApiController::email'); // before resource so it isn't read as an id
    $routes->resource('tasks', ['controller' => 'Api\TaskApiController']);
});
