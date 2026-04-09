<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Profile');
?>
<main class="page-shell" style="margin-top:14px; display:grid; gap:14px;">
  <section class="section-card">
    <h2>My Profile</h2>
    <div id="profile-alert" style="display:none;"></div>
    <form id="profile-form" class="form-row">
      <label class="field">Name<input id="name" type="text" required></label>
      <label class="field">Email<input id="email" type="email" required></label>
      <label class="field" style="grid-column:1 / -1;">New Password (optional)<input id="new_password" type="password" minlength="8"></label>
      <button class="btn-primary" type="submit">Update Profile</button>
    </form>
  </section>

  <section class="section-card">
    <h3>Marketplace & Affiliate Access</h3>
    <div id="profile-role-summary" style="display:grid; gap:8px;"></div>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;">
      <a class="btn-secondary" href="seller-dashboard.php">Open Seller Dashboard</a>
      <a class="btn-secondary" href="affiliate-dashboard.php">Open Affiliate Dashboard</a>
    </div>
  </section>

  <section class="section-card">
    <h3>Order History</h3>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th>Location</th><th>Action</th></tr></thead>
        <tbody id="orders-body"></tbody>
      </table>
    </div>
  </section>
</main>
<?php site_footer(['assets/js/profile.js']); ?>
