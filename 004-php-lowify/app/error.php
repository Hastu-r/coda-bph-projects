<?php

require_once "inc/page.inc.php";

$message = htmlspecialchars($_GET["message"] ?? "");

$html = <<<HTML
    <h1>Erreur</h1>
    <p>$message</p>
    <a href="artists.php">Retour à la page des artistes</a>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->addContent($html)
    ->render();