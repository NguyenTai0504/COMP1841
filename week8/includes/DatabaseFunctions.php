<?php
// COMP1841 Week 8, slides 43–47.
function totalJokes($pdo) {
    $query = $pdo->query('SELECT COUNT(*) FROM joke');
    $row = $query->fetch();
    return $row[0];
}
