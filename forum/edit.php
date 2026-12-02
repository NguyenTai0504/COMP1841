<?php
require __DIR__ . '/includes/Page.php';
require __DIR__ . '/includes/DatabaseFunctions.php';
require __DIR__ . '/includes/ForumFunctions.php';
try {
    require __DIR__ . '/includes/DatabaseConnection.php';
    $id = positiveId($_GET['id'] ?? null);
    $entry = null;
    if (array_key_exists('id', $_GET)) {
        $entry = $id ? questionDetails($pdo, $id) : null;
        if (!$entry) {
            failPage(404, 'Question not found', 'Choose an existing question to edit.');
        }
    }
    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);
    $images = query($pdo, 'SELECT id, label FROM forum_image ORDER BY id')->fetchAll();
    $form = ['title' => $entry['joketext'] ?? '', 'body' => $entry['body'] ?? '',
        'author' => $entry['authorid'] ?? null, 'topic' => $entry['categoryid'] ?? null,
        'image' => $entry['image_id'] ?? null];
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkToken();
        $form = ['title' => field($_POST, 'title'), 'body' => field($_POST, 'body'),
            'author' => positiveId($_POST['author'] ?? null), 'topic' => positiveId($_POST['topic'] ?? null),
            'image' => positiveId($_POST['image'] ?? null)];
        if ($form['title'] === '' || mb_strlen($form['title']) > 160) {
            $errors['title'] = 'Enter a question title of 1 to 160 characters.';
        }
        if ($form['body'] === '' || mb_strlen($form['body']) > 3000) {
            $errors['body'] = 'Enter details of 1 to 3,000 characters.';
        }
        if (!hasChoice($form['author'], $authors)) { $errors['author'] = 'Choose an author.'; }
        if (!hasChoice($form['topic'], $categories)) { $errors['topic'] = 'Choose a topic.'; }
        if (($_POST['image'] ?? '') !== '' && !hasChoice($form['image'], $images)) {
            $errors['image'] = 'Choose an image from the list or select No image.';
        }
        if (!$errors) {
            $savedId = saveQuestion($pdo, $id, $form);
            if ($savedId === null) {
                failPage(404, 'Question not found', 'This question was removed while you were editing.');
            }
            redirectTo('question.php?id=' . $savedId, $id ? 'Changes saved.' : 'Question published.');
        }
        http_response_code(422);
    }
    renderPage($id ? 'Edit question' : 'Ask a question', 'editor',
        compact('id', 'form', 'authors', 'categories', 'images', 'errors'));
} catch (PDOException $e) {
    databaseError($e);
}
