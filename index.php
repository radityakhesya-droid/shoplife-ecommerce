<?php
$currentPage = 'home';
require_once __DIR__ . '/data/categories.php';
require_once __DIR__ . '/data/products.php';
require_once __DIR__ . '/data/promotions.php';
require_once __DIR__ . '/data/mock-inventory.php';
require_once __DIR__ . '/components/category-card.php';
require_once __DIR__ . '/components/product-card.php';

$bestSellers = array_values(array_filter($products, fn($p) => !empty($p['is_best_seller'])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SHOPLIFE — Modern Fashion & Lifestyle Store</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <?php include __DIR__ . '/components/announcement-bar.php'; ?>
  <?php include __DIR__ . '/components/navbar.php'; ?>

  <main>
    <!-- HERO SECTION -->
    <section class="hero-section">
      <div class="container">
        <div class="hero-wrapper animate-hero">
          <div class="hero-bg-shape hero-bg-shape-1"></div>
          <div class="hero-bg-shape hero-bg-shape-2"></div>

          <div class="hero-content">
            <div class="hero-badge">
              <span class="hero-badge-pill pulse-badge">LIMITED TIME OFFER</span>
              <span>Diskon hingga 50% Koleksi Baru</span>
            </div>

            <h1 class="hero-title">
              Temukan Gaya <span>Terbaikmu</span> Setiap Hari.
            </h1>

            <p class="hero-subtitle">
              Pilihan fashion dan lifestyle terbaik untuk menemani setiap aktivitasmu — kurasi minimalis dengan kualitas bahan premium dan stok real-time.
            </p>

            <div class="hero-actions">
              <a href="#flash-sale" class="btn btn-primary">
                Belanja Sekarang <i data-lucide="arrow-right" width="18" height="18"></i>
              </a>
              <a href="products.php" class="btn btn-outline">
                Jelajahi Koleksi
              </a>
            </div>

            <div class="hero-stats">
              <div class="hero-stat-item">
                <strong>2.5K+</strong>
                <span>Produk Kurasi</span>
              </div>
              <div class="hero-stat-item">
                <strong>4.9/5</strong>
                <span>Rating Pelanggan</span>
              </div>
              <div class="hero-stat-item">
                <strong>Real-Time</strong>
                <span>Stok Tersinkronisasi</span>
              </div>
            </div>
          </div>

          <div class="hero-visual">
            <div class="hero-discount-float animate-float">
              <small>Hemat Hingga</small>
              <strong>50% OFF</strong>
            </div>

            <div class="hero-main-img">
              <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Koleksi Fashion Modern SHOPLIFE">
            </div>

            <div class="hero-side-stack">
              <div class="hero-side-card">
                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=500&q=80" alt="Classic Sneakers">
              </div>
              <div class="hero-side-card">
                <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=500&q=80" alt="Minimalist Backpack">
              </div>
            </div>

            <div class="hero-floating-card">
              <div class="hero-floating-icon">
                <i data-lucide="shield-check" width="20" height="20"></i>
              </div>
              <div>
                <strong>100% Original & Ready Stock</strong>
                <span>Terhubung ke Inventory System</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CATEGORY SECTION -->
    <section class="section reveal" id="kategori" style="padding-top:20px;">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Kategori Pilihan</h2>
            <p class="section-subtitle">Jelajahi koleksi berdasarkan kebutuhan gayamu.</p>
          </div>
          <a href="products.php" class="section-link">
            Semua Kategori <i data-lucide="chevron-right" width="16" height="16"></i>
          </a>
        </div>

        <div class="category-grid">
          <?php foreach ($categories as $idx => $cat): ?>
            <?php renderCategoryCard($cat, $idx === 0); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- FLASH SALE SECTION -->
    <?php include __DIR__ . '/components/flash-sale.php'; ?>

    <!-- TODAY'S RECOMMENDATION -->
    <section class="section reveal" id="rekomendasi">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Rekomendasi Untukmu</h2>
            <p class="section-subtitle">Produk pilihan yang mungkin kamu sukai.</p>
          </div>

          <div class="filter-tabs" role="tablist">
            <button class="filter-tab active" data-tab="all" type="button">Semua</button>
            <button class="filter-tab" data-tab="bestseller" type="button">Terlaris</button>
            <button class="filter-tab" data-tab="newest" type="button">Terbaru</button>
            <button class="filter-tab" data-tab="lowest" type="button">Harga Terendah</button>
            <button class="filter-tab" data-tab="discount" type="button">Diskon Terbesar</button>
          </div>
        </div>

        <div class="product-grid" id="recommendationGrid">
          <?php foreach (array_slice($products, 0, 8) as $product): ?>
            <?php renderProductCard($product); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- BEST SELLER SECTION -->
    <section class="section reveal" id="best-seller" style="background:var(--white);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
      <div class="container">
        <div class="section-header">
          <div>
            <h2 class="section-title">Produk Terlaris</h2>
            <p class="section-subtitle">Favorit pelanggan minggu ini dengan ulasan tertinggi.</p>
          </div>
          <a href="products.php?sort=popular" class="section-link">
            Lihat Semua <i data-lucide="arrow-right" width="16" height="16"></i>
          </a>
        </div>

        <div class="product-grid">
          <?php foreach (array_slice($bestSellers, 0, 8) as $product): ?>
            <?php renderProductCard($product, ['show_bestseller' => true]); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- INVENTORY INTEGRATION PREVIEW BANNER -->
    <section class="section reveal">
      <div class="container">
        <div class="promo-strip">
          <div>
            <span class="promo-strip-tag">
              <i data-lucide="layers" width="15" height="15"></i>
              Terintegrasi dengan Inventory System
            </span>
            <h2>Stok Akurat, Pengiriman Lebih Cepat.</h2>
            <p>
              Setiap SKU dan ketersediaan produk di SHOPLIFE disinkronkan langsung dengan sistem manajemen gudang untuk mencegah kehabisan stok saat checkout.
            </p>
            <a href="integration.php" class="btn btn-secondary">
              Buka Dashboard Integrasi <i data-lucide="arrow-up-right" width="17" height="17"></i>
            </a>
          </div>

          <div class="sync-preview-card">
            <div class="sync-status-row">
              <span style="color:var(--text-secondary);">Status Koneksi</span>
              <span class="status-pill connected"><span class="status-dot"></span> <?= htmlspecialchars($inventoryConfig['status']) ?></span>
            </div>
            <div class="sync-status-row">
              <span style="color:var(--text-secondary);">Inventory System</span>
              <strong><?= htmlspecialchars($inventoryConfig['system_name']) ?></strong>
            </div>
            <div class="sync-status-row">
              <span style="color:var(--text-secondary);">Total SKU Terintegrasi</span>
              <strong><?= (int)$inventoryConfig['total_sku'] ?> SKU Aktif</strong>
            </div>
            <div class="sync-status-row">
              <span style="color:var(--text-secondary);">Sinkronisasi Terakhir</span>
              <span><?= htmlspecialchars($inventoryConfig['last_sync']) ?></span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>
    window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  </script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/animations.js"></script>
</body>
</html>