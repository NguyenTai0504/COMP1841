<?php
// COMP1841 Week 4, slide 38.
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=week4;charset=utf8mb4', 'root', '');
    $sql = 'SELECT joketext FROM joke';
    $jokes = $pdo->query($sql);
} catch (PDOException $e) {
    $error = 'Unable to read the jokes from the database.';
}

include __DIR__ . '/templates/jokes.html.php';
