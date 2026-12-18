<?php

function handleError(string $message): void {
    echo $message;
    exit;
}

function validateIntInput(mixed $input): null|int {
    $sanitized = htmlspecialchars($input ?? " ");

    $validateInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    return $validateInt !== false ?
        (int) $validateInt :
        null ;
}

