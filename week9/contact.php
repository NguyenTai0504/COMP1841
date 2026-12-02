<?php
// Week 9 PHP_Email, slides 7–10, with configurable transport and validation.
require __DIR__ . '/includes/ContactMail.php';
$settings = require __DIR__ . '/includes/MailSettings.php';
$title = 'Contact the administrator';
$error = '';
$notice = '';
$email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
$message = trim(is_string($_POST['message'] ?? null) ? $_POST['message'] : '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpbrk($email, "\r\n") !== false
        || $message === '' || mb_strlen($message) > 3000) {
        http_response_code(422);
        $error = 'Enter a valid reply address and a message of 1 to 3,000 characters.';
    } elseif (sendContactMessage($settings, $email, $message)) {
        $notice = $settings['mode'] === 'local' ? 'Your message was saved to the local demo mailbox.'
            : 'Your message was accepted by the configured mail transport.';
        $email = $message = '';
    } else {
        http_response_code(503);
        $error = 'Your message could not be sent. Please try again later.';
    }
}
ob_start();
include __DIR__ . '/templates/mailform.html.php';
$output = ob_get_clean();
include __DIR__ . '/templates/layout.html.php';
