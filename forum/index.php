<?php
require __DIR__ . '/includes/Page.php';
require __DIR__ . '/includes/DatabaseFunctions.php';
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $categories = allCategories($pdo);
    $categoryId = positiveId($_GET['topic'] ?? null);
    if (isset($_GET['topic']) && $_GET['topic'] !== '' && !hasChoice($categoryId, $categories)) {
        failPage(400, 'Unknown topic', 'Choose a topic from the question board.');
    }
    $unanswered = field($_GET, 'unanswered') === '1';
    $questions = allJokes($pdo, $categoryId, $unanswered);
    $total = totalJokes($pdo);
    renderPage('Question board', 'board', compact('questions', 'categories', 'categoryId', 'unanswered', 'total'));
} catch (PDOException $e) {
    databaseError($e);
}
