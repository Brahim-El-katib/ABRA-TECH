<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $database->appendLine('newsletter.txt', date('Y-m-d H:i:s') . ' | ' . $email);
        $session->flash('success', 'Thank you! You are now subscribed to our newsletter.');
    } else {
        $session->flash('error', 'Please enter a valid email address.');
    }
}

$back = home_url();
$referer = $_SERVER['HTTP_REFERER'] ?? '';
if ($referer !== '') {
    $refererParts = parse_url($referer);
    $currentHost = $_SERVER['HTTP_HOST'] ?? '';
    if (!empty($refererParts['host']) && $currentHost !== '' && strcasecmp($refererParts['host'], $currentHost) === 0) {
        $back = $referer;
    }
}
header('Location: ' . $back);
exit;
