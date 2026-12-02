<?php
// Week 5 PDO connection, pointed at the forum's copy of the Week 9 schema.
$dsn = getenv('COMP1841_FORUM_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=comp1841_forum;charset=utf8mb4';
$pdo = new PDO($dsn, getenv('COMP1841_DB_USER') ?: 'root', getenv('COMP1841_DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
