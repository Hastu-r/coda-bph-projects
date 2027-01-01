<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";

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

$html = <<<HTML
HTML;

echo new HTMLPage("Lowify - Albums")
    ->addContent($html)
    ->render();