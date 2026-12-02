<?php
// COMP1841 Week 5, slides 8–10.
$title = 'Internet Joke Database';
ob_start();
include __DIR__ . '/templates/home.html.php';
$output = ob_get_clean();
include __DIR__ . '/templates/layout.html.php';
