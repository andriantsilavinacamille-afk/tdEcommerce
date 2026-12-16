<?php
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = trouver_categorie((int) $id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('produits', [
        'categorie' => $categorie,
        'produits'  => produits_par_categorie((int) $id),
    ], 'contenu');
    Flight::render('layout', ['titre' => $categorie['nom']]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $photos = array_column(photos_produit((int) $id), 'fichier');
    if (!$photos && $produit['photo']) {
        $photos = [$produit['photo']];          // repli : la photo principale
    }
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('fiche', [
        'produit' => $produit,
        'photos'  => $photos,
    ], 'contenu');
    Flight::render('layout', ['titre' => $produit['nom']]);
});

