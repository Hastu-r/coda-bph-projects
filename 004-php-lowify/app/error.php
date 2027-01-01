<?php

require_once "inc/page.inc.php";

$message = htmlspecialchars($_GET["message"] ?? "");

$html = <<<HTML
    <h1>Erreur</h1>
    <p>$message</p>
    <a href="index.php">Retour à la page d'acceuil</a>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->addContent($html)
    ->render();