<?php
// Local add-on to the Week 9 PHP_Email example. Keeps demo messages outside the web root.
function sendContactMessage(array $settings, string $replyTo, string $body): bool {
    if (!filter_var($replyTo, FILTER_VALIDATE_EMAIL) || strpbrk($replyTo, "\r\n") !== false) {
        return false;
    }
    $to = $settings['administrator'];
    $from = $settings['sender'];
    foreach ([$to, $from] as $address) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL) || strpbrk($address, "\r\n") !== false) {
            return false;
        }
    }
    $subject = 'Student enquiry';
    $headers = [
        'From' => $from, 'Reply-To' => $replyTo, 'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8', 'Content-Transfer-Encoding' => 'quoted-printable',
    ];
    $content = quoted_printable_encode(str_replace(["\r\n", "\r", "\n"], ["\n", "\n", "\r\n"], $body));
    if (in_array($settings['mode'], ['mail', 'capture'], true)) {
        return mail($to, $subject, $content, $headers);
    }
    if ($settings['mode'] !== 'local') {
        return false;
    }
    $folder = $settings['outbox'];
    if (!is_dir($folder) && !@mkdir($folder, 0700, true) && !is_dir($folder)) {
        return false;
    }
    $lines = ['Date: ' . date(DATE_RFC2822), 'To: ' . $to, 'Subject: ' . $subject];
    foreach ($headers as $name => $value) {
        $lines[] = $name . ': ' . $value;
    }
    $file = $folder . '/' . bin2hex(random_bytes(16)) . '.eml';
    $message = implode("\r\n", $lines) . "\r\n\r\n" . $content . "\r\n";
    return file_put_contents($file, $message, LOCK_EX) === strlen($message);
}
