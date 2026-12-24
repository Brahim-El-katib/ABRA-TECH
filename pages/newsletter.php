<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCsrf($_POST['_csrf'] ?? null)) {
        $session->flash('error', 'Your session expired. Please try again.');
    } elseif (is_honeypot_tripped()) {
        // Silent drop for automated spam bots
        $session->flash('success', 'Thank you! You are now subscribed to our newsletter.');
    } elseif (!$session->checkRateLimit('newsletter', 5, 600)) {
        $session->flash('error', 'Too many attempts. Please wait a few minutes and try again.');
    } else {
        $email = str_limit(strip_tags((string)($_POST['email'] ?? '')), 180);
        if ($email !== '' && !preg_match('/[\r\n]/', $email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $database->appendLine('newsletter.txt', date('Y-m-d H:i:s') . ' | ' . $email);
            $session->flash('success', 'Thank you! You are now subscribed to our newsletter.');
        } else {
            $session->flash('error', 'Please enter a valid email address.');
        }
    }
}

$back = home_url();
$referer = trim((string)($_SERVER['HTTP_REFERER'] ?? ''));
if ($referer !== '' && !preg_match('/[\r\n\x00]/', $referer)) {
    $refererParts = parse_url($referer);
    $scheme = strtolower((string)($refererParts['scheme'] ?? ''));
    $refHost = strtolower((string)($refererParts['host'] ?? ''));
    $currentHost = strtolower((string)preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    if (in_array($scheme, ['http', 'https'], true) && $refHost !== '' && $currentHost !== '' && hash_equals($currentHost, $refHost)) {
        $back = $referer;
    }
}
header('Location: ' . $back);
exit;
