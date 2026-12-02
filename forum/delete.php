<?php
require __DIR__ . '/includes/Page.php';
require __DIR__ . '/includes/DatabaseFunctions.php';
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $id = positiveId($_GET['id'] ?? null);
    $question = $id ? getJoke($pdo, $id) : null;
    if (!$question) {
        failPage(404, 'Question not found', 'This question is no longer on the board.');
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkToken();
        deleteJoke($pdo, $id);
        redirectTo('index.php', 'Question deleted.');
    }
    renderPage('Delete question', 'delete', compact('question'));
} catch (PDOException $e) {
    databaseError($e);
}
