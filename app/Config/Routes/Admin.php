<?php
$routes->group('admin', ['namespace' => 'App\Controllers\Admin','filter' => 'group:user,admin'], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Routes pour la gestion des utilisateurs (admin uniquement)
    $routes->group('users', ['filter' => 'group:admin'], function($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('form', 'Users::form');              // Création
        $routes->get('form/(:num)', 'Users::form/$1');    // Édition
        $routes->post('save', 'Users::save');             // Sauvegarde création
        $routes->post('save/(:num)', 'Users::save/$1');   // Sauvegarde mise à jour
        $routes->post('toggle-active/(:num)', 'Users::toggleActive/$1');
        $routes->get('delete/(:num)', 'Users::delete/$1');
        $routes->post('delete-avatar/(:num)', 'Users::deleteAvatar/$1');
    });

    // Routes pour les réglages (admin uniquement)
    $routes->group('reglages', ['filter' => 'group:admin'], function($routes) {
        $routes->get('/', 'Settings::index');
        $routes->post('save', 'Settings::save');
        $routes->post('delete-logo', 'Settings::deleteLogo');
    });

    $routes->group('rarity', ['filter' => 'group:admin'], function($routes) {
        $routes->get('/', 'Rarity::index');
        $routes->post('insert', 'Rarity::insert');
        $routes->post('update', 'Rarity::update');
        $routes->post('delete', 'Rarity::delete');
    });

    $routes->group('types-monstres', ['filter' => 'group:admin'], function($routes) {
        $routes->get('/', 'MonsterType::index');
        $routes->get('create', 'MonsterType::create');
        $routes->post('edit', 'MonsterType::edit');
        $routes->get('edit/(:num)', 'MonsterType::edit/$1');
        $routes->post('store', 'MonsterType::store');
        $routes->post('update', 'MonsterType::update');
        $routes->post('update/(:num)', 'MonsterType::update/$1');
        $routes->post('saveEffectiveness', 'MonsterType::saveEffectiveness');
        $routes->post('delete', 'MonsterType::delete');
        $routes->post('deleteImage', 'MonsterType::deleteImage');
    });
});