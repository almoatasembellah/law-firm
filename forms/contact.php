<?php
/**
 * Contact form handler.
 * Saves the request to the database (admin → Requests) and emails it to the firm.
 * Responds with JSON: { "ok": bool, "message": string, "field"?: string }
 */
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, bool $ok, string $message, ?string $field = null): void
{
    http_response_code($status);
    $out = ['ok' => $ok, 'message' => $message];
    if ($field !== null) {
        $out['field'] = $field;
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'Method not allowed.');
}

// Honeypot: real visitors never see or fill this field. Pretend success to bots.
if (!empty($_POST['website'])) {
    respond(200, true, 'Thank you, your message has been sent.');
}

$line = fn(string $key, int $max) => mb_substr(Mailer::oneLine((string)($_POST[$key] ?? '')), 0, $max);

$name    = $line('name', 100);
$email   = $line('email', 150);
$subject = $line('subject', 150);
$message = mb_substr(trim(str_replace("\r\n", "\n", (string)($_POST['message'] ?? ''))), 0, 5000);

if ($name === '') {
    respond(422, false, 'Please enter your name.', 'name');
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, false, 'Please enter a valid email address.', 'email');
}
if ($subject === '') {
    respond(422, false, 'Please enter a subject.', 'subject');
}
if (mb_strlen($message) < 10) {
    respond(422, false, 'Please write a slightly longer message.', 'message');
}

$ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);

// 1) Save to the database
$requestId = null;
try {
    $requestId = ContactRequest::create(compact('name', 'email', 'subject', 'message', 'ip'));
} catch (Throwable $e) {
    error_log('Contact form: could not save request: ' . $e->getMessage());
}

// 2) Email the firm
$adminLink = $requestId ? rtrim((string)config('site_url'), '/') . '/admin/?r=requests/show&id=' . $requestId : null;
$body = "New enquiry from the website contact form\n"
      . "------------------------------------------\n"
      . "Name:    {$name}\n"
      . "Email:   {$email}\n"
      . "Subject: {$subject}\n"
      . 'Sent:    ' . date('Y-m-d H:i') . "\n\n"
      . "Message:\n{$message}\n"
      . ($adminLink ? "\n------------------------------------------\nOpen in the admin panel: {$adminLink}\n" : '');

$sent = Mailer::send((string)config('mail_to'), 'Website enquiry: ' . $subject, $body, $email, $name);

if ($sent && $requestId) {
    try {
        ContactRequest::markEmailed($requestId);
    } catch (Throwable $e) {
        // not important enough to fail the request
    }
}

if (!$sent && !$requestId) {
    respond(500, false, 'Sorry, your message could not be sent right now. Please call us on 02-26445742 or email info@almahfouzlawfirm.com.');
}

respond(200, true, 'Thank you, your message has been sent. We will be in touch shortly.');
