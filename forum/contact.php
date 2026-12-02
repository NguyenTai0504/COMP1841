<?php
require __DIR__ . '/includes/Page.php';
require __DIR__ . '/includes/ContactMail.php';
$settings = require __DIR__ . '/includes/MailSettings.php';
$email = field($_POST, 'email');
$message = field($_POST, 'message');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strpbrk($email, "\r\n") !== false) {
        $errors['email'] = 'Enter a valid reply email address.';
    }
    if ($message === '' || mb_strlen($message) > 3000) {
        $errors['message'] = 'Enter a message of 1 to 3,000 characters.';
    }
    if ($errors) {
        http_response_code(422);
    } elseif (sendContactMessage($settings, $email, $message)) {
        redirectTo('contact.php', $settings['mode'] === 'local'
            ? 'Message saved to the local administrator mailbox.' : 'Your message was accepted by the mail transport.');
    } else {
        http_response_code(503);
        $deliveryError = 'The message could not be delivered. Your text is still here so you can try again.';
    }
}
renderPage('Contact the administrator', 'contact',
    compact('settings', 'email', 'message', 'errors') + ['deliveryError' => $deliveryError ?? '']);
