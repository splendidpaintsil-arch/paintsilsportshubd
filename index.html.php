<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Home');
?>
<main class="main-container page-shell">
  <aside class="sidebar">
    <a href="shop.php?"><i class="fa-solid fa-futbol"></i> Sports</a>
    <a href="shop.php?category=Jerseys"><i class="fa-solid fa-shirt"></i> Jerseys</a>
    <a href="shop.php?category=Gym Equipment"><i class="fa-solid fa-dumbbell"></i> Gym</a>
    <a href="shop.php?category=Football"><i class="fa-solid fa-futbol"></i> Football</a>
    <a href="shop.php?category=Basketball"><i class="fa-solid fa-basketball"></i> Basketball</a>
    <a href="shop.php?category=Accessories"><i class="fa-solid fa-list"></i> Other Categories</a>
  </aside>

  <div class="slider-container">
    <div class="slider">
      <img src="assets/images/realmadrid.jpeg" class="slide active" alt="Slide 1">
      <img src="assets/images/por.jpeg" class="slide" alt="Slide 2">
      <img src="assets/images/rwy.jpeg" class="slide" alt="Slide 3">
      <img src="assets/images/fl2.jpeg" class="slide" alt="Slide 4">
      <img src="assets/images/Ghana.jpeg" class="slide" alt="Slide 5">
      <img src="assets/images/yup.jpeg" class="slide" alt="Slide 6">
      <img src="assets/images/fl3.jpeg" class="slide" alt="Slide 7">
      <img src="assets/images/fl5.jpeg" class="slide" alt="Slide 8">
      <img src="assets/images/shoe 5.euip.jpg" class="slide" alt="Slide 9">
      <div class="dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
      </div>
    </div>
    <div class="side-promo">
      <h2>Fast Delivery</h2>
      <p>Order today, receive tomorrow</p>
      <a class="btn-secondary" href="shop.php">Shop Now</a>
    </div>
  </div>
</main>

<section class="flash-sales page-shell">
  <div class="flash-header">
    <div class="left"><i class="fa-solid fa-bolt"></i> Flash Sales</div>
    <a class="see-all" href="shop.php">SEE ALL ></a>
  </div>
  <div class="products-wrapper">
    <div class="products" id="products"></div>
  </div>
</section>

<section class="festival-wrap page-shell">
  <article class="festival-banner">
    <div class="festival-content">
      <p class="festival-tag">SportsHub Festival</p>
      <h2>Ghanaman Discount</h2>
      <div class="festival-pill">EXTRA <strong>-10%</strong> AT CHECKOUT</div>
      <p class="festival-time">10TH MAR | 12PM - 3PM ONLY</p>
      <p class="festival-meta">Min spend <strong>GHS 400</strong> | Max discount <strong>GHS 80</strong></p>
      <a class="festival-cta" href="shop.php?q=ghana">Shop Festival Deals</a>
      <div class="festival-dots" aria-hidden="true">
        <span class="active"></span><span></span><span></span><span></span>
      </div>
    </div>
    <div class="festival-image">
      <img src="assets/images/twin.jpeg" alt="SportsHub promo banner">
    </div>
  </article>
</section>

<section class="quick-discover page-shell">
  <div class="quick-discover-grid">
    <a class="quick-tile" href="register.php">
      <img src="assets/images/gh.jpeg" alt="Kumasi Marketplace">
      <p>Become An Affiliate On Paintsil Sports Hub</p>
    </a>
    <a class="quick-tile" href="shop.php?q=NFL">
      <img src="assets/images/ollpp.jpeg" alt="New Arrivals">
      <p>New Arrivals</p>
    </a>
    <a class="quick-tile" href="shop.php?category=Accessories">
      <img src="assets/images/gloves.equip.jpg" alt="Accessories">
      <p>Accessories</p>
    </a>
    <a class="quick-tile" href="shop.php?category=Jerseys">
      <img src="assets/images/realmadridaway.jpeg" alt="Match Day Kits">
      <p>Match Day Kits</p>
    </a>
    <a class="quick-tile" href="shop.php?q=Cutomize">
      <img src="assets/images/lllo.jpeg" alt="New This Week">
      <p>New This Week</p>
    </a>
    <a class="quick-tile" href="register.php">
      <img src="assets/images/por2.jpeg" alt="Sell on SportsHub">
      <p>Sell on Paintsil SportsHub</p>
    </a>

    <a class="quick-tile" href="shop.php?q=television">
      <img src="assets/images/mt.jpg" alt="Televisions">
      <p>Huge Fan</p>
    </a>
    <a class="quick-tile" href="shop.php?q=">
      <img src="assets/images/mie.jpeg" alt="Brand Days">
      <p>Customise Your Jersey</p>
    </a>
    <a class="quick-tile" href="shop.php?category=Gym+Equipment">
      <img src="assets/images/bk.equip.jpg" alt="Stay Fit">
      <p>Stay Fit</p>
    </a>
    <a class="quick-tile" href="shop.php?q=Boots">
      <img src="assets/images/shoe 4.equip.jpg" alt="Football Boots">
      <p>Football Boots</p>
    </a>
    <a class="quick-tile" href="shop.php?q=Accessories">
      <img src="assets/images/yup.jpeg" alt="Trending Now">
      <p>Trending Now</p>
    </a>
    <a class="quick-tile" href="shop.php?category=basketball">
      <img src="assets/images/bk5.jpg" alt="Home Fitness">
      <p>Home Fitness</p>
    </a>
  </div>
</section>

<section class="home-deals page-shell">
  <div class="home-deals-head">
    <h3>Deals You Don't Want to Miss | Up to 60% off</h3>
    <a href="shop.php">See All <i class="fa-solid fa-angle-right"></i></a>
  </div>
  <div id="home-deals-products" class="home-deals-grid"></div>
</section>

<section class="sponsored-products page-shell">
  <div class="sponsored-head">
    <h3>Sponsored products</h3>
  </div>
  <div id="sponsored-products-grid" class="sponsored-grid"></div>
</section>

<div id="multi-deals-sections" aria-live="polite"></div>

<section class="festival-wrap page-shell">
  <article class="festival-banner">
    <div class="festival-content">
      <p class="festival-tag">SportsHub Festival</p>
      <h2>World Cup  Discount</h2>
      <div class="festival-pill">EXTRA <strong>-10%</strong> AT CHECKOUT</div>
      <p class="festival-time">10TH JULY | 12PM - 3PM ONLY</p>
      <p class="festival-meta">Min spend <strong>GHS 400</strong> | Max discount <strong>GHS 80</strong></p>
      <a class="festival-cta" href="shop.php?q=Nation ">Shop Festival Deals</a>
      <div class="festival-dots" aria-hidden="true">
        <span class="active"></span><span></span><span></span><span></span>
      </div>
    </div>
    <div class="festival-image">
      <img src="assets/images/wbp.jpeg" alt="SportsHub promo banner">
    </div>
  </article>
</section>

<section class="site-info-block page-shell">
  <h2>Paintsil Sports Hub: Built for Players and Fans</h2>
  <p>
    Welcome to <strong>Paintsil Sports Hub</strong>, your home for quality sports products in Ghana. We focus on what athletes and supporters actually
    need: <strong>official-style jerseys, match and training footballs, boots, gloves, shin guards, and gym equipment</strong> for every level.
  </p>
  <p>
    Whether you are preparing for match day, school competitions, weekend training, or personal fitness goals, our catalog is organized to help
    you find the right gear quickly, with secure checkout and reliable delivery.
  </p>

  <h3>Everything Sports, One Place</h3>
  <p>
    Shop club-inspired jersey collections, durable football boots, performance accessories, and home-gym essentials. We also run regular sports
    deals so you can save on your favorite items without compromising quality.
  </p>
  <p>
    At <strong>Paintsil Sports Hub</strong>, the goal is simple: help you play better, train smarter, and represent your team with confidence.
  </p>
</section>
<?php site_footer(['assets/js/input.js?v=20260407d']); ?>

