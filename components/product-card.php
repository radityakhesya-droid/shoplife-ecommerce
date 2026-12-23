<?php
if (!function_exists('renderProductCard')) {
function renderProductCard($product, $options = []) {
    $showProgress = $options['show_progress'] ?? false;
    $showBestSeller = $options['show_bestseller'] ?? false;

    $id = (int)$product['id'];
    $sku = htmlspecialchars($product['sku']);
    $name = htmlspecialchars($product['name']);
    $category = htmlspecialchars($product['category']);
    $image = htmlspecialchars($product['image']);
    $price = formatRupiah($product['price']);
    $originalPrice = formatRupiah($product['original_price']);
    $discount = (int)$product['discount'];
    $rating = number_format($product['rating'], 1);
    $sold = (int)$product['sold'];
    $stock = (int)$product['stock'];
    $initialStock = max(1, (int)($product['initial_stock'] ?? 50));
    $soldPercent = min(92, max(15, round((($initialStock - $stock) / $initialStock) * 100)));

    $fallbackSvg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='440' fill='%23EFE8DD'%3E%3Crect width='100%25' height='100%25'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%237A8490' font-family='sans-serif' font-size='16'%3ESHOPLIFE%3C/text%3E%3C/svg%3E";

    $bestBadgeHtml = ($showBestSeller || !empty($product['is_best_seller'])) && $showBestSeller
        ? '<span class="badge-bestseller">Best Seller</span>'
        : '';

    $progressHtml = '';
    if ($showProgress) {
        $progressHtml = <<<HTML
        <div class="stock-progress" title="{$stock} tersisa">
          <div class="stock-progress-fill" style="width: {$soldPercent}%;"></div>
        </div>
        HTML;
    }

    $stockClass = $stock <= 15 ? 'stock-low' : '';

    echo <<<HTML
    <article class="product-card" data-product-id="{$id}" data-category="{$product['category_id']}">
      <div class="product-thumb">
        <div class="product-badges">
          <span class="badge-discount">-{$discount}%</span>
          {$bestBadgeHtml}
        </div>
        <button class="wishlist-btn" type="button" data-wishlist-id="{$id}" aria-label="Simpan ke wishlist">
          <i data-lucide="heart" width="17" height="17"></i>
        </button>
        <a href="product-detail.php?id={$id}">
          <img src="{$image}" alt="{$name}" loading="lazy" onerror="this.src='{$fallbackSvg}'">
        </a>
      </div>
      <div class="product-body">
        <div class="product-meta-top">
          <span class="product-cat">{$category}</span>
          <span class="product-rating">
            <i data-lucide="star" width="13" height="13"></i> {$rating}
          </span>
        </div>
        <a href="product-detail.php?id={$id}" class="product-name">{$name}</a>
        <div class="product-price-row">
          <span class="price-current">{$price}</span>
          <span class="price-original">{$originalPrice}</span>
        </div>
        <div class="product-stock-info">
          <span class="{$stockClass}">{$stock} tersisa</span>
          <span>{$sold} terjual</span>
        </div>
        {$progressHtml}
        <button class="add-cart-btn" type="button" data-add-cart="{$id}" data-sku="{$sku}">
          <i data-lucide="shopping-bag" width="16" height="16"></i>
          <span>Tambah ke Keranjang</span>
        </button>
      </div>
    </article>
    HTML;
}
}