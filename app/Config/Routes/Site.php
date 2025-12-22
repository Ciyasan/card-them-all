<?php

// Routes pour les comptes utilisateurs
$routes->group('account', ['namespace' => 'App\Controllers\Front'], function($routes) {
    // Inscription
    $routes->get('register', 'Account::register');
    $routes->post('register', 'Account::doRegister');

    // Profil (nécessite d'être connecté)
    $routes->get('profile', 'Account::profile', ['filter' => 'group:user,admin']);
    $routes->post('profile', 'Account::updateProfile', ['filter' => 'group:user,admin']);
    $routes->post('delete-avatar', 'Account::deleteAvatar', ['filter' => 'group:user,admin']);

    // Routes pour la collection de monstres utilisateurs (EN DEHORS du groupe account)
    $routes->group('collections-monstres', [ 'filter' => 'group:user, admin'], function($routes) {
        $routes->get('/', 'MonsterCollection::index');
    });

});
    // dataTable
    $routes->post('datatable/searchdatatable', 'DataTable::searchdatatable');


