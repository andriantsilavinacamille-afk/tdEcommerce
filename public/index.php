<?php
// public/index.php : point d'entrée unique (routes)

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if ($path !== false && is_file(__DIR__ . $path)) {
        return false;
    }
}
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produits.php';
require __DIR__ . '/../app/config/route.php';

// Dossier des vues
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion SQLite (créée à la première utilisation de Flight::db())
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Accueil
Flight::route('/', function () {
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('home', [], 'contenu');
    Flight::render('layout', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $produits = produits_par_categorie($id);
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('produits', ['produits' => $produits], 'contenu');
    Flight::render('layout', ['titre' => 'Produits']);
});

Flight::start();
