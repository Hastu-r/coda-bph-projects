<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";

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

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    WHERE id = :id
    SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des albums");
}

if (1 !== count($albums)) {
    handleError("Album non trouvé");
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist ar
    INNER JOIN album al 
    ON al.artist_id = ar.id
    WHERE al.id = :id
    SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT * 
    FROM song so
    INNER JOIN album al 
    ON so.album_id = al.id
    WHERE al.id = :id 
    ORDER BY so.id
    SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupérations des chansons");
}

// Possible d'optimiser les requêtes en réduisant le nombre et le champs
// Puis affichage comme d'hab des infos, voir sur deezer comme inspi de quoi mettre exactement

// Typiquement pour les infos de l'artiste y'a que le nom et une mini cover
// Pour l'album y'a le nom, la cover et la realease date (rien à changer)
// Pour les chansons y'a le nom, le numéro et le nom du groupe ce qui est un peu con 
// mais pas forcément car utile en cas de feat mais ici y'en à pas donc autant mettre la durée