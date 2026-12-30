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
    $sortie = substr($sortie, 0, 4);

    return <<<HTML
        <p>$name</p>
        <img src="$cover">
        <p>$sortie</p>
    HTML;
}