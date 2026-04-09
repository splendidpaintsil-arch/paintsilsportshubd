<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Cart', 'cart-only');
?>
<main class="cart-shell">
  <section class="cart-stage">
    <div id="cart-empty-state" class="jumia-empty-state" hidden>
      <div class="jumia-empty-icon"><i class="fa-solid fa-cart-shopping"></i></div>
      <h3 id="cart-empty-title">Ooops! Your cart is empty!</h3>
      <p id="cart-empty-text">Browse our categories to discover our sports goods</p>
      <a id="cart-empty-action" class="jumia-empty-btn" href="index.php">Start Shopping</a>
    </div>

    <section id="cart-filled-state" class="cart-layout" hidden>
      <div class="cart-main-card">
        <div class="cart-main-head">
          <h2>Cart (<span id="cart-lines-count">0</span>)</h2>
          <button id="clear-cart-btn" class="btn-secondary" type="button">Clear Cart</button>
        </div>
        <div id="cart-items" class="cart-items-list"></div>
      </div>

      <aside class="cart-summary-card">
        <h3>CART SUMMARY</h3>
        <div class="cart-summary-line">
          <span>Subtotal</span>
          <strong id="cart-total">GHS 0.00</strong>
        </div>
        <p class="cart-summary-note">
          Save up to GHC 50 on your delivery fee for orders above GHC 150. Prepaid only.
        </p>
        <a class="btn-primary cart-checkout-btn" href="checkout.php">
          Checkout (<span id="cart-total-inline">GHS 0.00</span>)
        </a>
      </aside>
    </section>
  </section>

  <section id="recently-viewed-section" class="cart-recently-viewed" hidden>
    <h3>Recently Viewed</h3>
    <div id="recently-viewed-grid" class="recently-viewed-grid"></div>
  </section>
</main>
<?php site_footer(['assets/js/cart.js?v=20260407b']); ?>

