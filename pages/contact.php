<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'contact';
$pageTitle = 'Contact';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCsrf($_POST['_csrf'] ?? null)) {
        $session->flash('error', 'Your session expired. Please refresh and try again.');
        header('Location: ' . page_url('contact.php'));
        exit;
    }
    if (is_honeypot_tripped()) {
        $session->flash('success', 'Your message was sent successfully! We will get back to you shortly.');
        header('Location: ' . page_url('contact.php'));
        exit;
    }
    if (!$session->checkRateLimit('contact', 5, 600)) {
        $session->flash('error', 'Too many messages sent. Please wait a few minutes and try again.');
        header('Location: ' . page_url('contact.php'));
        exit;
    }

    $nom = str_limit(strip_tags((string)($_POST['nom'] ?? '')), 120);
    $email = str_limit(strip_tags((string)($_POST['email'] ?? '')), 180);
    $message = str_limit(strip_tags((string)($_POST['message'] ?? '')), 1200);
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $session->flash('error', 'Please enter a valid email address.');
    } elseif ($nom !== '' && $message !== '') {
        $cleanField = static fn(string $value): string => str_replace(["\r", "\n", '|'], ' ', $value);
        $line = date('Y-m-d H:i:s') . ' | ' . $cleanField($nom) . ' | ' . $cleanField($email) . ' | ' . $cleanField($message);
        $database->appendLine('messages.txt', $line);
        $session->flash('success', 'Your message was sent successfully! We will get back to you shortly.');
    } else {
        $session->flash('error', 'Please fill in your name and message.');
    }
    header('Location: ' . page_url('contact.php'));
    exit;
}

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>">Home</a> / Contact</div>
    <h1>Want to get in touch?</h1>
    <p class="muted">Our team answers all your questions as quickly as possible.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div>
      <div class="contact-card reveal">
        <div class="ic"><?= icon_3d('phone', 28) ?></div>
        <div><b>Phone / WhatsApp</b><p><a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= h(CONTACT_PHONE_DISPLAY) ?></a></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><?= icon_3d('mail', 28) ?></div>
        <div><b>Email</b><p><a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><?= icon_3d('pin', 28) ?></div>
        <div><b data-i18n="contact_address">Address</b><p><?= h(CONTACT_ADDRESS) ?></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><?= icon_3d('clock', 28) ?></div>
        <div><b data-i18n="contact_hours">Hours</b><p data-i18n="contact_hours_val">Monday – Saturday: 9am – 7pm</p></div>
      </div>
    </div>

    <form method="post" action="<?= page_url('contact.php') ?>" class="form-card reveal">
      <?= csrf_field() ?>
      <?= honeypot_field() ?>
      <div class="form-group">
        <label data-i18n="contact_name">Full name *</label>
        <input type="text" name="nom" maxlength="120" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" maxlength="180">
      </div>
      <div class="form-group">
        <label>Message *</label>
        <textarea name="message" rows="5" maxlength="1200" required></textarea>
      </div>
      <button type="submit" class="btn btn--primary btn--block" data-i18n="contact_send">Send message</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
