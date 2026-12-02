<?php
// Week 5, slides 20 and 32.
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $sql = 'SELECT id, joketext FROM joke ORDER BY id';
    $jokes = $pdo->query($sql);
    $title = 'Jokes list';
    ob_start();
    include __DIR__ . '/templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    http_response_code(503);
    $title = 'Database unavailable';
    $output = 'The jokes could not be loaded.';
}
include __DIR__ . '/templates/layout.html.php';
