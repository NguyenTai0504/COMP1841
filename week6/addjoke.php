<?php
// Week 6, Edit jokes, slide 3. The author is fixed at this stage.
$title = 'Add a new joke';
$text = trim(is_string($_POST['joketext'] ?? null) ? $_POST['joketext'] : '');
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($text === '') {
            http_response_code(422);
            $error = 'Enter some joke text.';
        } else {
            $sql = 'INSERT INTO joke (joketext, jokedate, authorid) VALUES (:joketext, CURDATE(), 1)';
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':joketext', $text);
            $stmt->execute();
            header('Location: jokes.php', true, 303);
            exit;
        }
    }
    ob_start();
    include __DIR__ . '/templates/addjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    http_response_code(503);
    $output = 'The joke could not be saved. Check the database connection and your choices.';
}
include __DIR__ . '/templates/layout.html.php';
