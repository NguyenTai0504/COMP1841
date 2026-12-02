<?php
// Week 9, Adding to the function library, slide 16. Delete only on a posted form.
$title = 'Delete joke';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    $output = 'Use the Delete button in the jokes list.';
} elseif (!$id) {
    http_response_code(400);
    $output = 'Choose a valid joke.';
} else {
    try {
        require __DIR__ . '/../includes/DatabaseConnection.php';
        require __DIR__ . '/../includes/DatabaseFunctions.php';
        deleteJoke($pdo, $id);
        header('Location: jokes.php', true, 303);
        exit;
    } catch (PDOException $e) {
        http_response_code(503);
        $output = 'The joke could not be deleted.';
    }
}
include __DIR__ . '/../templates/admin_layout.html.php';
