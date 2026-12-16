<?php
// app/models/categorie.php : accès à la table categorie


function liste_categories(): array
{
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $st = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

