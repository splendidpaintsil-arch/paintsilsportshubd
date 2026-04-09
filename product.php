<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Product', 'product-single-body');
?>
<main class="product-single-page page-shell">
  <div id="product-container" class="single-product-wrap"></div>
</main>
<section class="page-shell product-review-section">
  <div class="section-card product-review-card">
    <h3>Customer Reviews</h3>
    <div id="reviews-wrap"></div>
    <hr>
    <h4>Add Review</h4>
    <form id="review-form" class="form-row product-review-form">
      <label class="field">Rating
        <select id="rating">
          <option value="5">5</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1</option>
        </select>
      </label>
      <label class="field">Comment<input id="comment" type="text" placeholder="Write a short review"></label>
      <button class="btn-primary" type="submit">Submit</button>
    </form>
  </div>
</section>
<?php site_footer(['assets/js/product.js?v=20260407b']); ?>

