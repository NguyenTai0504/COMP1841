<?php
// Week 8, slides 25 and 43–47.
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    require __DIR__ . '/includes/DatabaseFunctions.php';
    $totalJokes = totalJokes($pdo);
    $sql = 'SELECT joke.id, joketext, name, email, categoryName FROM joke
            INNER JOIN author ON joke.authorid = author.id
            INNER JOIN category ON joke.categoryid = category.id ORDER BY joke.id';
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
