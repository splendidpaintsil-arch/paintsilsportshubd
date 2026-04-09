<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Track Order');
?>
<main class="page-shell" style="margin-top:14px;">
  <section class="section-card">
    <h2>Track Order</h2>
    <form id="track-form" class="form-row" style="grid-template-columns:1fr auto;">
      <label class="field">Order ID<input id="order_id" type="number" min="1" placeholder="Enter order ID"></label>
      <button class="btn-primary" type="submit">Track</button>
    </form>
    <div id="track-summary" style="margin-top:10px;"></div>
    <div class="progress" style="margin:10px 0;"><div id="track-fill"></div></div>
    <div id="timeline"></div>
  </section>
</main>
<?php site_footer(['assets/js/track.js']); ?>
