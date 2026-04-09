<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Order Success');
?>
<main class="page-shell" style="margin-top:14px;">
  <section class="section-card">
    <h2>Order Confirmation</h2>
    <div id="success-wrap"></div>
  </section>
</main>
<?php site_footer(['assets/js/order-success.js']); ?>
