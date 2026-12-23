<?php
$flashSaleProducts = array_values(array_filter($products, fn($p) => !empty($p['is_flash_sale'])));
?>
<section class="section reveal" id="flash-sale">
  <div class="container">
    <div class="flash-sale-box">
      <div class="section-header">
        <div class="flash-header-left">
          <div>
            <div class="flash-title-badge">
              <i data-lucide="zap" width="24" height="24" fill="currentColor"></i>
              <span>Flash Sale</span>
            </div>
            <p class="section-subtitle">Penawaran terbatas, jangan sampai terlewat.</p>
          </div>

          <div class="countdown-group" aria-label="Hitung mundur Flash Sale">
            <span class="countdown-box" id="fsHours">03</span>
            <span class="countdown-sep">:</span>
            <span class="countdown-box" id="fsMinutes">45</span>
            <span class="countdown-sep">:</span>
            <span class="countdown-box" id="fsSeconds">18</span>
          </div>
        </div>

        <a href="promotions.php" class="section-link">
          Lihat Semua Promo <i data-lucide="arrow-right" width="16" height="16"></i>
        </a>
      </div>

      <div class="product-grid-5 flash-scroll-grid">
        <?php foreach (array_slice($flashSaleProducts, 0, 5) as $item): ?>
          <?php renderProductCard($item, ['show_progress' => true]); ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>