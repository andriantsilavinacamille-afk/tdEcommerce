<?php
// app/models/categorie.php : accès à la table categorie


function liste_categories(): array
{
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

