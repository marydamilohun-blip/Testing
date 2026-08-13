<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

function clean_text(string $value, int $max = 3000): string {
    $value = trim($value);
    $value = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $value) ?? '';
    return mb_substr($value, 0, $max);
}

function clean_header(string $value, int $max = 160): string {
    $value = trim($value);
    $value = preg_replace('/[\r\n]+/', ' ', $value) ?? '';
    $value = preg_replace('/[\x00-\x1F\x7F]/', ' ', $value) ?? '';
    return mb_substr($value, 0, $max);
}

$name = clean_header($_POST['name'] ?? '', 100);
$email = trim($_POST['email'] ?? '');
$phone = clean_header($_POST['phone'] ?? '', 40);
$contact_method = clean_header($_POST['contact_method'] ?? '', 40);
$service = clean_header($_POST['service'] ?? '', 100);
$urgency = clean_header($_POST['urgency'] ?? '', 40);
$subject = clean_header($_POST['subject'] ?? '', 160);
$message = clean_text($_POST['message'] ?? '', 5000);
$consent = isset($_POST['consent']) && $_POST['consent'] === 'yes';
$website = trim($_POST['website'] ?? ''); // honeypot

if ($website !== '') {
    http_response_code(400);
    exit('Unable to process request.');
}

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '' || !$consent) {
    header('Location: ticket.html?status=invalid');
    exit;
}

/*
 * Basic anti-header-injection protection.
 */
if (preg_match('/[\r\n]/', $email)) {
    header('Location: ticket.html?status=invalid');
    exit;
}

try {
    $ticket = 'GH-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
} catch (Throwable $e) {
    $ticket = 'GH-' . date('Ymd-His');
}

$submitted = date('F j, Y \a\t g:i A T');

$emailSubject = 'New Confidential Inquiry — ' . $ticket;

$body = <<<MAIL
Grey Hat Investigators — New Confidential Inquiry

Ticket: {$ticket}
Submitted: {$submitted}

CLIENT
Name: {$name}
Email: {$email}
Phone: {$phone}
Preferred contact: {$contact_method}

CASE
Service: {$service}
Urgency: {$urgency}
Subject: {$subject}

MESSAGE
{$message}

---
This inquiry was submitted through the Grey Hat Investigators website.
MAIL;

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headers[] = 'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM . '>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'X-Mailer: PHP/' . PHP_VERSION;

$sent = mail(
    COMPANY_EMAIL,
    $emailSubject,
    $body,
    implode("\r\n", $headers)
);

if (!$sent) {
    error_log('Grey Hat ticket mail failed for ticket ' . $ticket);
    header('Location: ticket.html?status=error');
    exit;
}

/*
 * Confirmation email to the client. It uses the business mailbox as the sender
 * and the client's address as the recipient.
 */
$clientSubject = 'Grey Hat Investigators — Inquiry Received ' . $ticket;
$clientBody = <<<MAIL
Hello {$name},

Thank you for contacting Grey Hat Investigators.

Your confidential inquiry has been received.

Ticket reference: {$ticket}

Our team will review your inquiry and contact you using the information you provided.

For urgent matters, you may contact us at:
516-835-2631
Info@greyhat.site

Please keep your ticket reference for future correspondence.

Grey Hat Investigators
Discretion. Precision. Results.
MAIL;

$clientHeaders = [];
$clientHeaders[] = 'MIME-Version: 1.0';
$clientHeaders[] = 'Content-Type: text/plain; charset=UTF-8';
$clientHeaders[] = 'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM . '>';
$clientHeaders[] = 'Reply-To: ' . COMPANY_EMAIL;
$clientHeaders[] = 'X-Mailer: PHP/' . PHP_VERSION;

@mail(
    $email,
    $clientSubject,
    $clientBody,
    implode("\r\n", $clientHeaders)
);

header('Location: ticket.html?status=success&ticket=' . rawurlencode($ticket));
exit;
?>
