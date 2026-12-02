<?php
// COMP1841 Week 6, Edit jokes, slides 6–7.
$title = 'Edit joke';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_var($post ? ($_POST['jokeid'] ?? null) : ($_GET['id'] ?? null), FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]);
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $stmt = $pdo->prepare('SELECT * FROM joke WHERE id = :id');
    $stmt->execute([':id' => $id ?: 0]);
    $joke = $stmt->fetch();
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
                $stmt = $pdo->prepare('UPDATE joke SET joketext = :joketext WHERE id = :id');
                $stmt->execute([':joketext' => $joke['joketext'], ':id' => $id]);
                header('Location: jokes.php', true, 303);
                exit;
            }
        }
        ob_start();
        include __DIR__ . '/templates/editjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    http_response_code(503);
    $output = 'The joke could not be loaded or updated.';
}
include __DIR__ . '/templates/layout.html.php';
