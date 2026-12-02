<?php
// COMP1841 Week 5. Local XAMPP connection for this week's snapshot.
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=comp1841_w5;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
