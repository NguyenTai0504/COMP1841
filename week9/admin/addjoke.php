<?php
// Week 9, Adding to the function library, slides 17–18.
$title = 'Add a new joke';
$text = trim(is_string($_POST['joketext'] ?? null) ? $_POST['joketext'] : '');
try {
    require __DIR__ . '/../includes/DatabaseConnection.php';
    require __DIR__ . '/../includes/DatabaseFunctions.php';
    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);
    $authorId = filter_var($_POST['authors'] ?? null, FILTER_VALIDATE_INT);
    $categoryId = filter_var($_POST['categories'] ?? null, FILTER_VALIDATE_INT);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($text === '' || !in_array($authorId, array_map('intval', array_column($authors, 'id')), true)
            || !in_array($categoryId, array_map('intval', array_column($categories, 'id')), true)) {
            http_response_code(422);
            $error = 'Enter a joke and select an author and category.';
        } else {
            insertJoke($pdo, $text, $authorId, $categoryId);
            header('Location: jokes.php', true, 303);
            exit;
        }
    }
    ob_start();
    include __DIR__ . '/../templates/addjoke.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    http_response_code(503);
    $output = 'The joke could not be saved. Check the database connection and your choices.';
}
include __DIR__ . '/../templates/admin_layout.html.php';
