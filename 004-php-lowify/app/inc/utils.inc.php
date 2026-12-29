<?php

function handleError(string $message): void {
    echo $message ."\n";
    exit;
}

function validateIntInput(mixed $input): nullint {
    $sanitized = htmlspecialchars($input ?? "");
    $validateInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    return $validateInt !== false ?
        (int) $validateInt :
        null;
}

function troncateNumber(string $test): string {
    if (strlen($test) > 6 ) {
        $test = substr($test, 0, -6);
        $test = substr_replace($test, ".", -1, 0);
        $test .=  "M";
        return $test;
    }
    if (strlen($test) > 3) {
        $test = strrev($test);
        $test = substr($test, 3);
        $test = strrev($test);
        $test .= "k";
        return $test;
    }
    return $test;
}

function formatDuration(int $seconds): string {
    $minutes = intdiv($second, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}