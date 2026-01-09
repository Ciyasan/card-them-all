<?php

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {
  $routes->group('auth', function ($routes) {
    $routes->post('token', 'Auth::token');
    $routes->get('validate-token', 'Auth::validateToken');
    //$routes->post('login', 'Auth::login');
  });
  $routes->group('monster', ['filter' => 'apitoken'], function ($routes) {
    $routes->get('/', 'Monster::index'); // Get /api/monster
    $routes->post('/', 'Monster::create'); // Post /api/monster
    $routes->get('(:num)', 'Monster::show/$1'); // Get /api/monster/1
    $routes->put('(:num)', 'Monster::update/$1'); // Put /api/monster/1
    $routes->delete('(:num)', 'Monster::delete/$1'); // Delete /api/monster/1
  });
});
