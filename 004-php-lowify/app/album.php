<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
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

$albumId = validateIntInput($_GET["id"]);

if (is_null($albumId) === true) {
    handleError("Album inconnu");
}

$albumsArtistes = [];
try {
    $albumsArtistes = $db->executeQuery(<<<SQL
    SELECT ar.name AS arName, ar.cover AS arCover, al.name AS alName, al.cover AS alCover, al.release_date AS alReleaseDate
    FROM album al
    INNER JOIN artist ar
    ON al.artist_id = ar.id
    WHERE al.id = :id
    SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des albums");
}

if (1 !== count($albumsArtistes)) {
    handleError("Album non trouvé");
}

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT so.name AS name, so.duration AS duration
    FROM song so
    INNER JOIN album al 
    ON so.album_id = al.id
    WHERE al.id = :id 
    ORDER BY so.id
    SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupérations des chansons");
}

$listeSongs = "";
foreach ($songs as $song) {
    $listeSongs .= renderSongsAlbum($song);
}

$ficheAlbum = "";
foreach ($albumsArtistes as $album) {
    $ficheAlbum .= renderAlbum($album);
}

$ficheAlbum .= <<<HTML
    <ol>
        $listeSongs
    </ol>
HTML;

$html = <<<HTML
    $ficheAlbum
HTML;

echo new HTMLPage("Lowify - Albums")
    ->addContent($html)
    ->render();