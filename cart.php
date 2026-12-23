<?php
$currentPage = 'cart';
require_once __DIR__ . '/data/products.php';
require_once __DIR__ . '/data/promotions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang Belanja — SHOPLIFE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <?php include __DIR__ . '/components/announcement-bar.php'; ?>
  <?php include __DIR__ . '/components/navbar.php'; ?>

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb">
        <a href="index.php">Beranda</a>
        <i data-lucide="chevron-right" width="14" height="14"></i>
        <strong style="color:var(--secondary);">Keranjang Belanja</strong>
      </nav>
      <h1 class="page-title">Keranjang Belanja</h1>
      <p class="section-subtitle">Periksa kembali item pilihanmu sebelum melanjutkan ke checkout.</p>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div class="two-col-layout">
        <!-- Daftar Item -->
        <div class="surface-card">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            <h2 style="font-size:1.15rem;">Produk di Keranjang (<span id="cartPageCount">0</span>)</h2>
            <button type="button" id="clearCartBtn" style="background:none;border:none;color:var(--danger);font-size:0.84rem;font-weight:600;cursor:pointer;">
              Kosongkan Keranjang
            </button>
          </div>
          <div id="cartPageList"></div>
        </div>

        <!-- Ringkasan Pesanan -->
        <aside class="surface-card sticky-summary">
          <h3 style="font-size:1.12rem;margin-bottom:16px;">Ringkasan Belanja</h3>

          <!-- Voucher -->
          <div style="margin-bottom:18px;">
            <label class="form-label" style="display:block;margin-bottom:8px;">Kode Voucher</label>
            <div style="display:flex;gap:8px;">
              <input type="text" id="voucherInput" class="form-control" placeholder="Contoh: SHOPLIFE10">
              <button type="button" id="applyVoucherBtn" class="btn btn-secondary" style="padding:10px 18px;border-radius:12px;">Pakai</button>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;">
              <?php foreach ($promotions as $promo): ?>
                <button type="button" class="filter-tab voucher-chip" data-code="<?= htmlspecialchars($promo['code']) ?>" style="padding:5px 11px;font-size:0.74rem;">
                  <?= htmlspecialchars($promo['code']) ?> &bull; <?= htmlspecialchars($promo['title']) ?>
                </button>
              <?php endforeach; ?>
            </div>
            <p id="voucherMsg" style="font-size:0.78rem;margin-top:8px;color:var(--success);display:none;"></p>
          </div>

          <div class="summary-row">
            <span>Subtotal Produk</span>
            <strong id="sumSubtotal">Rp0</strong>
          </div>
          <div class="summary-row">
            <span>Diskon Voucher</span>
            <strong id="sumDiscount" style="color:var(--success);">-Rp0</strong>
          </div>
          <div class="summary-row">
            <span>Estimasi Ongkir</span>
            <strong id="sumShipping">Rp20.000</strong>
          </div>
          <div class="summary-row summary-total">
            <span>Total Estimasi</span>
            <strong id="sumTotal">Rp0</strong>
          </div>

          <a href="checkout.php" id="proceedCheckoutBtn" class="btn btn-primary" style="width:100%;margin-top:18px;">
            Lanjut ke Checkout <i data-lucide="arrow-right" width="18" height="18"></i>
          </a>
          <a href="category.php?cat=all" class="btn btn-soft" style="width:100%;margin-top:10px;">
            Lanjut Belanja
          </a>
        </aside>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>
    window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.SHOPLIFE_PROMOTIONS = <?= json_encode($promotions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  </script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/cart.js"></script>
</body>
</html>