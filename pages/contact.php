<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'contact';
$pageTitle = 'Contact';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $session->flash('error', 'Please enter a valid email address.');
    } elseif ($nom !== '' && $message !== '') {
      $cleanField = static fn(string $value): string => str_replace(["\r", "\n", '|'], ' ', strip_tags($value));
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
        <div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.7a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></div>
        <div><b>Phone / WhatsApp</b><p><a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= h(CONTACT_PHONE_DISPLAY) ?></a></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        <div><b>Email</b><p><a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 22s7-6.4 7-12a7 7 0 1 0-14 0c0 5.6 7 12 7 12Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.6" stroke="currentColor" stroke-width="2"/></svg></div>
        <div><b>Adresse</b><p><?= h(CONTACT_ADDRESS) ?></p></div>
      </div>
      <div class="contact-card reveal">
        <div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
        <div><b>Hours</b><p>Monday – Saturday: 9am – 7pm</p></div>
      </div>
    </div>

    <form method="post" action="<?= page_url('contact.php') ?>" class="reveal">
      <div class="form-group">
        <label>Nom complet *</label>
        <input type="text" name="nom" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email">
      </div>
      <div class="form-group">
        <label>Message *</label>
        <textarea name="message" rows="5" required></textarea>
      </div>
      <button type="submit" class="btn btn--primary btn--block">Envoyer le message</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
