<?php
// Shared layout follows the lab's controller -> output buffer -> template pattern.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['form_token'] ??= bin2hex(random_bytes(32));

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $data, string $key): string {
    return is_string($data[$key] ?? null) ? trim($data[$key]) : '';
}

function positiveId($value): ?int {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function hasChoice(?int $id, array $choices): bool {
    return $id !== null && in_array($id, array_map('intval', array_column($choices, 'id')), true);
}

function fieldState(array $errors, string $key): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="error-' . h($key) . '"' : '';
}

function renderPage(string $title, string $template, array $data = []): void {
    extract($data, EXTR_SKIP);
    $notice = $_SESSION['notice'] ?? '';
    unset($_SESSION['notice']);
    ob_start();
    require __DIR__ . '/../templates/' . $template . '.html.php';
    $output = ob_get_clean();
    require __DIR__ . '/../templates/layout.html.php';
}

function failPage(int $status, string $title, string $message): void {
    http_response_code($status);
    renderPage($title, 'error', ['message' => $message]);
    exit;
}

function checkToken(): void {
    if (!hash_equals($_SESSION['form_token'], field($_POST, 'token'))) {
        failPage(403, 'Form expired', 'Open the form again, then submit your changes.');
    }
}

function redirectTo(string $url, string $notice): void {
    $_SESSION['notice'] = $notice;
    header('Location: ' . $url, true, 303);
    exit;
}

function databaseError(PDOException $error): void {
    error_log($error->getMessage());
    failPage(503, 'Database unavailable', 'The forum could not finish this request. Please try again.');
}
