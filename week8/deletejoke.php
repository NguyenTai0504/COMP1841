<?php
// Week 5, slides 46 and 49. Delete only on a posted form.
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
        require __DIR__ . '/includes/DatabaseConnection.php';
        $stmt = $pdo->prepare('DELETE FROM joke WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: jokes.php', true, 303);
        exit;
    } catch (PDOException $e) {
        http_response_code(503);
        $output = 'The joke could not be deleted.';
    }
}
include __DIR__ . '/templates/layout.html.php';
