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

$artistId = validateIntInput($_GET["id"]);

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id = :id
    SQL, ['id' => $artistID]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

if (1 !== count($artist)) {
    handleError('Artiste non trouvé');
}

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, album.cover
        FROM song
        INNER JOIN album
            ON album.id = song.album_id
            WHERE song.artist_id = :id
        ORDER BY song.note DESC
        LIMIT 5
    SQL, ['id' => $artistID]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT id, name, cover, release_date
    FROM album
    WHERE artist_id = :id
    ORDER BY release_date DESC
    SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

// Je pense ça marche pas je sais plus à quoi ressemble $artist
$ficheArtist = "";
$ficheArtist .= renderArtistInfos($artist);

$html = <<<HTML
<h1>Artiste</h1>
$artist[4]
HTML;

echo new HTMLPage("Lowify - Artiste")
    ->addContent($html)
    ->render();