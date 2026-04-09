<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Checkout');
?>
<main class="page-shell" style="display:grid; grid-template-columns:1.3fr 1fr; gap:14px; margin-top:16px;">
  <section class="section-card">
    <h2>Checkout</h2>
    <div id="checkout-alert" style="display:none;"></div>
    <form id="checkout-form" class="field" style="gap:10px;">
      <label class="field">Shipping Address
        <textarea id="shipping_address" rows="4" required placeholder="Street, City, Region"></textarea>
      </label>
      <label class="field">Payment Method
        <select id="payment_method">
          <option value="card">Card Payment</option>
          <option value="paypal">PayPal</option>
          <option value="stripe">Stripe</option>
          <option value="cod">Cash on Delivery</option>
        </select>
      </label>
      <div id="card-box" class="field">
        <label>Card Number<input id="card_number" type="text" placeholder="4242 4242 4242 4242"></label>
        <small>Simulation: even last digit = paid, odd = failed</small>
      </div>
      <button class="btn-primary" type="submit">Place Order</button>
    </form>
  </section>
  <aside class="section-card">
    <h3>Order Summary</h3>
    <div id="checkout-summary"></div>
  </aside>
</main>
<?php site_footer(['assets/js/checkout.js?v=20260407a']); ?>
