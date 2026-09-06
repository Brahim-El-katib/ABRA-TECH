<?php
// Simple not-found view. Included by pages when a slug/category isn't found.
http_response_code(404);
?>
<section class="section notfound">
  <div class="container notfound__box">
    <div class="notfound__code">404</div>
    <h1>Page not found</h1>
    <p>Sorry, the page you're looking for doesn't exist — it may have moved or been removed. Try heading back to the homepage or browsing our categories.</p>
    <div class="notfound__actions">
      <a class="btn btn--primary" href="<?= home_url() ?>">Back to Home</a>
      <a class="btn btn--ghost" href="<?= page_url('categorie.php') ?>">Browse products</a>
    </div>
  </div>
</section>
