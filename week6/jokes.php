<?php
// Week 6, More tables, slide 12.
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $sql = 'SELECT joke.id, joketext, name, email FROM joke
            INNER JOIN author ON joke.authorid = author.id ORDER BY joke.id';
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
