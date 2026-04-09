<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site_layout.php';
site_header('Paintsil Sports Hub | Shop');
?>
<main class="page-shell">
  <section class="section-card shop-results-head">
    <div class="shop-title-row">
      <h2>Shop All Products <span id="shop-results-count">(0 products found)</span></h2>
      <label class="shop-sort-wrap" for="shop-sort">
        Sort by:
        <select id="shop-sort">
          <option value="popular">Popularity</option>
          <option value="newest">Newest</option>
          <option value="price_asc">Price: Low to High</option>
          <option value="price_desc">Price: High to Low</option>
          <option value="name_asc">Name: A-Z</option>
        </select>
      </label>
    </div>

    <form id="shop-search-form" class="shop-search-inline">
      <input id="shop-search-input" type="text" placeholder="Search products, categories or keywords">
      <button class="btn-primary" type="submit">Search</button>
    </form>
    <p id="shop-search-meta"></p>
  </section>

  <section class="products" id="shop-products"></section>
  <div id="pager" class="shop-pager"></div>
</main>
<?php site_footer(['assets/js/shop.js?v=20260407a']); ?>
