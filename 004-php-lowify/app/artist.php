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

if (is_null($artistId) === true) {
    handleError('Artiste inconnu');
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id = :id
    SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

if (1 !== count($artists)) {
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
    SQL, ['id' => $artistId]);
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

$ficheArtist = "";
foreach ($artists as $artist) {
    $ficheArtist .= renderArtistInfos($artist);
}

$ficheSongs = "";
foreach ($songs as $song) {
    $ficheSongs .= renderTopSongs($song);
}

$ficheAlbums = "";
foreach ($albums as $album) {
    $ficheAlbums .= renderAlbums($album);
}

$html = <<<HTML
<h1>Artiste</h1>
    <section>
        $ficheArtist
    </section>
    <section>
        $ficheSongs
    </section>
    <section>
        $ficheAlbums
    </section>
HTML;

echo new HTMLPage("Lowify - Artiste")
    ->addContent($html)
    ->render();