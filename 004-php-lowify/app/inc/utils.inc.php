<?php

function handleError(string $message): void {
    $message = urlencode($message);
    header("Location: error.php?message=$message");
    exit;
}

function validateIntInput(mixed $input): ?int {
    $sanitized = htmlspecialchars($input ?? "");
    $validateInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    return $validateInt !== false ?
        (int) $validateInt :
        null;
}

function troncateNumber(string $nbAudits): string {
    $nbAudits = (float) $nbAudits;
    if ($nbAudits >= 1000000) {
        $nbAudits = $nbAudits / 1000000;
        return is_int($nbAudits) === true ?
            (string) $nbAudits . "M":
            (string) round($nbAudits, 1) . "M";
    }
    if ($nbAudits >= 1000) {
        $nbAudits = $nbAudits / 1000;
        return is_int($nbAudits) === true ?
            (string) $nbAudits . "k":
            (string) round($nbAudits, 1) . "k";
    }
    return (string) $nbAudits;
}

function formatDuration(int $seconds): string {
    $minutes = intdiv($seconds, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}