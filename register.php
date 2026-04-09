<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Paintsil Sports Hub</title>
  <link rel="stylesheet" href="assets/css/auth.css">
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h2>Create Account</h2>
      <p>Join Paintsil Sports Hub</p>
      <div id="auth-alert" style="display:none;"></div>
      <form id="register-form">
        <div class="input-box"><input id="name" type="text" placeholder="Full Name" required></div>
        <div class="input-box"><input id="email" type="email" placeholder="Email" required></div>
        <div class="input-box">
          <select id="account_type">
            <option value="buyer">Buyer Account</option>
            <option value="seller">Seller Account</option>
            <option value="both">Seller + Buyer Account</option>
          </select>
        </div>
        <div class="input-box"><input id="store_name" type="text" placeholder="Store Name (for seller option)"></div>
        <div class="input-box"><input id="phone" type="text" placeholder="Phone (optional)"></div>
        <label style="display:flex; align-items:center; gap:8px; font-size:14px; color:#1f4ea3;">
          <input id="become_affiliate" type="checkbox"> Also join affiliate program
        </label>
        <div class="input-box"><input id="password" type="password" placeholder="Password (8+ chars)" minlength="8" required></div>
        <button class="auth-btn" type="submit">Register</button>
      </form>
      <p class="switch">Already have account? <a href="login.php">Login</a></p>
    </div>
  </div>
  <script src="assets/js/common.js"></script>
  <script src="assets/js/auth.js"></script>
</body>
</html>
