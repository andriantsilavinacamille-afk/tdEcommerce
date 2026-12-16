<?php
require_once __DIR__ . '/../models/categorie.php';
// app/helpers.php : fonctions communes aux routes

/**
 * Rend une page complète : header + contenu + footer injectés dans le layout.
 *
 * @param string $vue     nom de la vue de contenu (ex. 'home', 'produits', 'fiche')
 * @param array  $donnees variables transmises à la vue (ex. ['produits' => $produits])
 */
function page(string $vue, array $donnees = []): void
{
    // ETAPE 1 : remplacer par  $categories = liste_categories();
    $categories =liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);

}

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie((int) $id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'titre'     => $categorie['nom'],
        'categorie' => $categorie,
        'produits'  => produits_par_categorie((int) $id),
    ]);
});

