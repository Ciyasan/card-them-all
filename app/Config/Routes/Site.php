<?php

// Routes pour les comptes utilisateurs
$routes->group('account', ['namespace' => 'App\Controllers\Front'], function ($routes) {
    // Inscription
    $routes->get('register', 'Account::register');
    $routes->post('register', 'Account::doRegister');

    // Profil (nécessite d'être connecté)
    $routes->get('profile', 'Account::profile', ['filter' => 'group:user,admin']);
    $routes->post('profile', 'Account::updateProfile', ['filter' => 'group:user,admin']);
    $routes->post('delete-avatar', 'Account::deleteAvatar', ['filter' => 'group:user,admin']);
});

// Routes pour la collection de monstres utilisateurs
$routes->group('front/collections-monstres', ['namespace' => 'App\Controllers\Front', 'filter' => 'group:user,admin'], function ($routes) {
    $routes->get('/', 'MonsterCollection::index');
});

// Route pour réclamer le booster gratuit
$routes->post('claim-free-booster', 'Front\Booster::claimFreeBooster', ['filter' => 'group:user,admin']);

// dataTable
$routes->post('datatable/searchdatatable', 'DataTable::searchdatatable');
