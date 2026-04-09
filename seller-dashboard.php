<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Seller Dashboard');
?>
<main class="page-shell" style="margin-top:14px; display:grid; gap:14px;">
  <section class="section-card">
    <h2>Seller Dashboard</h2>
    <div id="seller-alert" style="display:none;"></div>
    <p id="seller-status-text">Loading seller profile...</p>
    <form id="seller-apply-form" class="form-row">
      <label class="field">Store Name<input id="seller_store_name" required></label>
      <label class="field">Phone<input id="seller_phone"></label>
      <label class="field" style="grid-column:1/-1;">Store Bio<textarea id="seller_bio" rows="2"></textarea></label>
      <label class="field">Payout Method
        <select id="seller_payout_method">
          <option value="momo">Mobile Money</option>
          <option value="paypal">PayPal</option>
          <option value="bank">Bank Transfer</option>
        </select>
      </label>
      <label class="field">Payout Account<input id="seller_payout_account" placeholder="Wallet / PayPal / Bank account"></label>
      <button class="btn-primary" type="submit">Save Seller Application</button>
    </form>
  </section>

  <section class="kpi-grid" id="seller-kpis">
    <div class="kpi"><h4>Products</h4><p id="seller-kpi-products">0</p></div>
    <div class="kpi"><h4>Orders</h4><p id="seller-kpi-orders">0</p></div>
    <div class="kpi"><h4>Pending Shipments</h4><p id="seller-kpi-ship">0</p></div>
    <div class="kpi"><h4>Total Sales</h4><p id="seller-kpi-sales">GHS 0.00</p></div>
    <div class="kpi"><h4>Available Earnings</h4><p id="seller-kpi-avail">GHS 0.00</p></div>
    <div class="kpi"><h4>Paid Earnings</h4><p id="seller-kpi-paid">GHS 0.00</p></div>
  </section>

  <section class="section-card">
    <h3>Add / Edit Seller Product</h3>
    <form id="seller-product-form" class="form-row" enctype="multipart/form-data">
      <input type="hidden" id="seller_product_id" name="id">
      <label class="field">Name<input id="seller_product_name" name="name" required></label>
      <label class="field">Price<input id="seller_product_price" name="price" type="number" min="0.01" step="0.01" required></label>
      <label class="field">Category
        <select id="seller_product_category" name="category">
          <option>Football</option><option>Basketball</option><option>Jerseys</option><option>Accessories</option><option>Gym Equipment</option>
        </select>
      </label>
      <label class="field">Stock<input id="seller_product_stock" name="stock" type="number" min="0" required></label>
      <label class="field" style="grid-column:1/-1;">Description<textarea id="seller_product_desc" name="description" rows="3" required></textarea></label>
      <label class="field" style="grid-column:1/-1;">Image<input id="seller_product_image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"></label>
      <button class="btn-primary" type="submit">Save Product</button>
    </form>
  </section>

  <section class="section-card">
    <h3>My Products</h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Action</th></tr></thead>
        <tbody id="seller-products-body"></tbody>
      </table>
    </div>
  </section>

  <section class="section-card">
    <h3>Seller Orders & Shipment</h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Order</th><th>Product</th><th>Customer</th><th>Qty</th><th>Payment</th><th>Shipment</th><th>Tracking Note</th><th>Action</th></tr></thead>
        <tbody id="seller-orders-body"></tbody>
      </table>
    </div>
  </section>

  <section class="section-card">
    <h3>Request Seller Payout</h3>
    <form id="seller-payout-form" class="form-row">
      <label class="field">Amount<input id="seller_payout_amount" type="number" min="1" step="0.01" required></label>
      <label class="field">Method
        <select id="seller_payout_method_req">
          <option value="momo">Mobile Money</option>
          <option value="paypal">PayPal</option>
          <option value="bank">Bank Transfer</option>
        </select>
      </label>
      <label class="field" style="grid-column:1/-1;">Payout Account<input id="seller_payout_account_req" required></label>
      <button class="btn-primary" type="submit">Submit Payout Request</button>
    </form>

    <div class="table-wrap" style="margin-top:12px;">
      <table class="table">
        <thead><tr><th>ID</th><th>Amount</th><th>Method</th><th>Account</th><th>Status</th><th>Date</th></tr></thead>
        <tbody id="seller-payouts-body"></tbody>
      </table>
    </div>
  </section>
</main>
<?php site_footer(['assets/js/seller.js?v=20260406a']); ?>
