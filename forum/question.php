<?php
require __DIR__ . '/includes/Page.php';
require __DIR__ . '/includes/DatabaseFunctions.php';
require __DIR__ . '/includes/ForumFunctions.php';
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $id = positiveId($_GET['id'] ?? null);
    $question = $id ? questionDetails($pdo, $id) : null;
    if (!$question) {
        failPage(404, 'Question not found', 'This question is no longer on the board.');
    }
    $authors = allAuthors($pdo);
    $errors = [];
    $authorId = null;
    $body = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkToken();
        $authorId = positiveId($_POST['author'] ?? null);
        $body = field($_POST, 'body');
        if (!hasChoice($authorId, $authors)) {
            $errors['author'] = 'Choose an author.';
        }
        if ($body === '' || mb_strlen($body) > 3000) {
            $errors['body'] = 'Enter an answer of 1 to 3,000 characters.';
        }
        if (!$errors) {
            // A question may disappear after the form opened. Insert only if it still exists.
            $saved = query($pdo, 'INSERT INTO answer (jokeid, authorid, body)
                SELECT id, :author, :body FROM joke WHERE id = :id',
                ['author' => $authorId, 'body' => $body, 'id' => $id]);
            if (!$saved->rowCount()) {
                failPage(404, 'Question not found', 'This question is no longer on the board.');
            }
            redirectTo('question.php?id=' . $id . '#answers', 'Answer posted.');
        }
        http_response_code(422);
    }
    $answers = questionAnswers($pdo, $id);
    renderPage($question['joketext'], 'question', compact('question', 'answers', 'authors', 'authorId', 'body', 'errors'));
} catch (PDOException $e) {
    databaseError($e);
}
