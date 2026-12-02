<?php
// COMP1841 Week 9, Adding to the function library, slides 13–15.
$title = 'Edit joke';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_var($post ? ($_POST['jokeid'] ?? null) : ($_GET['id'] ?? null), FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]);
try {
    require __DIR__ . '/../includes/DatabaseConnection.php';
    require __DIR__ . '/../includes/DatabaseFunctions.php';
    $joke = getJoke($pdo, $id ?: 0);
    if (!$joke) {
        http_response_code(404);
        $output = 'Joke not found.';
    } else {
        if ($post) {
            $joke['joketext'] = trim(is_string($_POST['joketext'] ?? null) ? $_POST['joketext'] : '');
            if ($joke['joketext'] === '') {
                http_response_code(422);
                $error = 'Enter some joke text.';
            } else {
                updateJoke($pdo, $id, $joke['joketext']);
                header('Location: jokes.php', true, 303);
                exit;
            }
        }
        ob_start();
        include __DIR__ . '/../templates/editjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    http_response_code(503);
    $output = 'The joke could not be loaded or updated.';
}
include __DIR__ . '/../templates/admin_layout.html.php';
