<?php

require_once "inc/utils.inc.php";

function renderArtistCard(array $artistData): string {
    $name = htmlspecialchars($artistData["name"] ?? "");
    $cover = htmlspecialchars($artistData["cover"] ?? "");
    $id = htmlspecialchars($artistData["id"] ?? "");

    return <<<HTML
        <img src="$cover" alt="cover">
        <a href="artist.php?id=$id">$name</a>
    HTML;
}

function renderArtistInfos(array $artistData): string {
    $name = htmlspecialchars($artistData["name"] ?? "");
    $cover = htmlspecialchars($artistData["cover"] ?? "");
    $bio = htmlspecialchars($artistData["biography"] ?? "");
    $listeners = htmlspecialchars($artistData["monthly_listeners"] ?? "");
    $listeners = troncateNumber($listeners);

    return <<<HTML
        <img src="$cover">
        <p>$name</p>
        <p>$bio</p>
        <p>$listeners</p>
    HTML;
}

function renderTopSongs(array $songsData): string {
    $name = htmlspecialchars($songsData["name"] ?? "");
    $cover = htmlspecialchars($songsData["cover"] ?? "");
    $note = htmlspecialchars($songsData["note"] ?? "");
    $duree = htmlspecialchars($songsData["duration"] ?? "");
    $duree = formatDuration($duree);

    return <<<HTML
        <p>$name</p>
        <img src="$cover">
        <p>$note</p>
        <p>$duree</p>
    HTML;
}

function renderAlbums(array $albumsData): string {
    $name = htmlspecialchars($albumsData["name"] ?? "");
    $cover = htmlspecialchars($albumsData["cover"] ?? "");
    $sortie = htmlspecialchars($albumsData["release_date"] ?? "");
    $id = htmlspecialchars($albumsData["id"] ?? "");
    $sortie = substr($sortie, 0, 4);

    return <<<HTML
        <a href="album.php?id=$id">$name</a>
        <img src="$cover">
        <p>$sortie</p>
    HTML;
}

function renderSongsAlbum(array $songsData): string {
    $name = htmlspecialchars($songsData["name"] ?? "");
    $duree = htmlspecialchars($songsData["duration"] ?? "");
    $duree = formatDuration($duree);

    return <<<HTML
        <li>$name $duree</li>
    HTML;
}

function renderAlbum(array $albumData): string {
    $coverAr = htmlspecialchars($albumData["arCover"] ?? "");
    $nameAr = htmlspecialchars($albumData["arName"] ?? "");
    $nameAl = htmlspecialchars($albumData["alName"] ?? "");
    $coverAl = htmlspecialchars($albumData["alCover"] ?? "");
    $releaseDateAl = htmlspecialchars($albumData["alReleaseDate"] ?? "");
    $releaseDateAl = substr($releaseDateAl, 0, 10);

    return <<<HTML
        <img src="$coverAl">
        <p>$nameAl</p>
        <img src="$coverAr">
        <p>$nameAr</p>
        <p>$releaseDateAl</p>
    HTML;    
}

function renderTopTrading(array $topArtistsData): string {
    $name = htmlspecialchars($topArtistsData["name"] ?? "");
    $cover = htmlspecialchars($topArtistsData["cover"] ?? "");
    $id = htmlspecialchars($topArtistsData["id"] ?? "");

    return <<<HTML
        <img src="$cover">
        <a href="artist.php?id=$id">$name</a>
    HTML;
}

function renderTopSorties(array $recentAlbums): string {
    $name = htmlspecialchars($recentAlbums["name"] ?? "");
    $cover = htmlspecialchars($recentAlbums["cover"] ?? "");
    $id = htmlspecialchars($recentAlbums["id"] ?? "");

    return <<<HTML
        <img src="$cover">
        <a href="album.php?id=$id">$name</a>
    HTML;
}

// Affiche la même chose, un album donc 1 fonction
function renderTopAlbums(array $topAlbums): string {

}