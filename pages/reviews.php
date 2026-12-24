<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'reviews';
$pageTitle = 'Customer Reviews';

$reviews = [
    ['nom' => 'Youssef B.', 'ville' => 'Agadir', 'note' => 5, 'texte' => 'Ordered a laptop and got it in 3 days, perfect packaging and an authentic product. Thank you ABRA TECH!'],
    ['nom' => 'Salma K.', 'ville' => 'Casablanca', 'note' => 5, 'texte' => 'The monitor I bought is great value and very good quality. Customer service replied fast on WhatsApp.'],
    ['nom' => 'Anas T.', 'ville' => 'Rabat', 'note' => 4, 'texte' => 'My PS5 arrived on time, delivery was just a bit late over the weekend but everything else was great.'],
    ['nom' => 'Imane E.', 'ville' => 'Marrakech', 'note' => 5, 'texte' => 'Bought a smartwatch as a gift for my sister, she loved it! We will definitely order again.'],
    ['nom' => 'Hamza L.', 'ville' => 'Tanger', 'note' => 5, 'texte' => 'Very professional, they answered all my questions about specs before I bought my PC.'],
    ['nom' => 'Nawal S.', 'ville' => 'Fès', 'note' => 4, 'texte' => 'The Smart TV arrived within 48h, excellent quality and a very sharp image. Highly recommended!'],
];

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <span data-i18n="nav_reviews">Reviews</span></div>
    <h1>What our customers are saying</h1>
    <p class="muted" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;"><?= stars_3d(5, 16) ?> <span>4.8/5 &middot; from over 1,200 happy customers all over Morocco</span></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="review-grid">
      <?php foreach ($reviews as $r): ?>
        <div class="review-card reveal">
          <span class="review-card__quote">&#8221;</span>
          <div class="review-card__stars"><?= stars_3d((float)$r['note'], 16) ?></div>
          <p>&laquo; <?= h($r['texte']) ?> &raquo;</p>
          <div class="review-card__who">
            <div class="avatar"><?= h(mb_substr($r['nom'], 0, 1)) ?></div>
            <div><b><?= h($r['nom']) ?></b><span><?= h($r['ville']) ?> &middot; <span data-i18n="verified_customer">Verified customer</span></span></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
