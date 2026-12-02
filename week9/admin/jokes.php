<?php
// COMP1841 Week 9, Adding to the function library, slide 19.
try {
    require __DIR__ . '/../includes/DatabaseConnection.php';
    require __DIR__ . '/../includes/DatabaseFunctions.php';
    $jokes = allJokes($pdo);
    $totalJokes = totalJokes($pdo);
    $title = 'Jokes list';
    ob_start();
    include __DIR__ . '/../templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    http_response_code(503);
    $title = 'Database unavailable';
    $output = 'The jokes could not be loaded.';
}
include __DIR__ . '/../templates/admin_layout.html.php';
