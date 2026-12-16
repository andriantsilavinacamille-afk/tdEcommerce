<?php
function produits_par_categorie(int $idCategorie): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}   

function fiche_produit(int $id): ?array
{
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
           FROM produit p JOIN categorie c ON c.id = p.categorie_id
          WHERE p.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function photos_produit(int $id): array
{
    return [];
}