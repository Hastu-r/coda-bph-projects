<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données");
}

$topArtistes = [];
try {
    $topArtistes = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    ORDER BY monthly_listeners DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Artiste inconnu");
}

$recentAlbums = [];
try {
    $recentAlbums = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    ORDER BY release_date DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Album inconnu");
}

$topAlbums = [];
try {
    $topAlbums = $db->executeQuery(<<<SQL
    SELECT al.name, AVG(so.note) 
    FROM album al
    INNER JOIN song so ON so.album_id = al.id
    GROUP BY al.name
    ORDER BY AVG(so.note) DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Album inconnu");
}

$html = <<<HTML
HTML;

echo new HTMLPage("Lowify - Albums")
    ->addContent($html)
    ->render();