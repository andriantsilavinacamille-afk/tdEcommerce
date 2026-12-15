<?php
// public/index.php : point d'entrée unique (routes)

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

// Dossier des vues
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion SQLite (créée à la première utilisation de Flight::db())
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();
