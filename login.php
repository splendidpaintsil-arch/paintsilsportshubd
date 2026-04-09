<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Paintsil Sports Hub</title>
  <link rel="stylesheet" href="assets/css/auth.css">
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h2>Welcome Back</h2>
      <p>Login to continue shopping</p>
      <div id="auth-alert" style="display:none;"></div>
      <form id="login-form">
        <div class="input-box"><input id="email" type="email" placeholder="Email" required></div>
        <div class="input-box"><input id="password" type="password" placeholder="Password" required></div>
        <button class="auth-btn" type="submit">Login</button>
      </form>
      <p class="switch">No account? <a href="register.php">Register</a></p>
    </div>
  </div>
  <script src="assets/js/common.js"></script>
  <script src="assets/js/auth.js"></script>
</body>
</html>
