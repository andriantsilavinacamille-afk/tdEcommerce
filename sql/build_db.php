<?php
// Équivalent de :  sqlite3 data/shop.db < sql/schema.sql   (si le client sqlite3 n'est pas installé)
// Usage :  php sql/build_db.php
$db = __DIR__ . '/../data/shop.db';
$pdo = new PDO('sqlite:' . $db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Base créée : $db\n";
