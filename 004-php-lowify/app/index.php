<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/components.inc.php";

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
    SELECT al.name AS name, al.cover AS cover, al.id AS id
    FROM album al
    INNER JOIN song so ON so.album_id = al.id
    GROUP BY al.name, al.id, al.cover
    ORDER BY AVG(so.note) DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Album inconnu");
}

$ficheTopTrend = "";
foreach($topArtistes as $topArtiste) {
    $ficheTopTrend .= renderTopTrading($topArtiste);
}

$ficheTopSortie = "";
foreach($recentAlbums as $recentAlbum) {
    $ficheTopSortie .= renderTopSorties($recentAlbum);
}

$ficheTopAlbum = "";
foreach($topAlbums as $topAlbum) {
    $ficheTopAlbum .= renderTopSorties($topAlbum);
}

$html = <<<HTML
    <h2>Top trending</h2>
        $ficheTopTrend
    <h2>Top Sorties</h2>
        $ficheTopSortie
    <h2>Top albums</h2>
        $ficheTopAlbum
    <h3><a href="artists.php">Artistes</a></h3>
HTML;

echo new HTMLPage("Lowify - Albums")
    ->addContent($html)
    ->render();