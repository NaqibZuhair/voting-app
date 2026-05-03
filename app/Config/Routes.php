<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('/auth/logout', 'Auth::logout');

$routes->get('/vote', 'Vote::index');
$routes->post('/vote/submitVote', 'Vote::submitVote');

$routes->get('/dashboard', 'Dashboard::index');
