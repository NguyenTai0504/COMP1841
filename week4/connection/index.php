<?php
// COMP1841 Week 4, slide 26. Connection settings are for the local XAMPP database.
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=week4;charset=utf8mb4', 'root', '');
    $output = 'Database Connection Established';
} catch (PDOException $e) {
    $output = 'Unable to connect to the database server.';
}

include __DIR__ . '/templates/output.html.php';
