<?php
// COMP1841 Week 4, Displaying-Images, slides 3–11.
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=week4;charset=utf8mb4', 'root', '');
    $jokes = $pdo->query('SELECT joketext, jokedate, image FROM joke ORDER BY id');
} catch (PDOException $e) {
    http_response_code(503);
    $error = 'Unable to load the gallery.';
}
include __DIR__ . '/templates/gallery.html.php';
