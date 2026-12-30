<?php

function renderArtistCard(array $artistData): string {
    $name = $artistData["name"];
    $cover = $artistData["cover"];

    return <<<HTML
        <img src="$cover" alt="cover">
        <p>$name</p>
    HTML;
}

// Revoir à partir de là
function renderArtistInfos(array $artistData): string {
    $name = $artistData["name"];
    $cover = $artistData["cover"];
    $bio = $artistData["biographie"];
    $listeners = $artistData["monthy_listeners"];

    return <<<HTML
        <img src="$cover">
        <p>$name</p>
        <p>$bio</p>
        <p>$listeners</p>
    HTML;
}

function renderSongs(array $songsData): string {
    $name = $songsData["name"];
    $cover = $songsData["cover"];
    $note = $songsData["note"];
    $duree = $songsData["duration"];

    return <<<HTML
        <p>$name</p>
        <img src="$cover">
        <p>$note</p>
        <p>$duree</p>
    HTML;
}