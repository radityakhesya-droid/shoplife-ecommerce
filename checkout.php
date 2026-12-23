<?php
require_once __DIR__ . '/config/auth.php';
require_auth();
?>
<?php
$currentPage = 'checkout';
require_once __DIR__ . '/data/products.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout — SHOPLIFE</title>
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
        <a href="cart.php">Keranjang</a>
        <i data-lucide="chevron-right" width="14" height="14"></i>
        <strong style="color:var(--secondary);">Checkout</strong>
      </nav>
      <h1 class="page-title">Checkout Pesanan</h1>
      <p class="section-subtitle">Lengkapi alamat pengiriman dan pilih metode pembayaran. Pesanan akan langsung disimulasikan ke Inventory System.</p>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <form id="checkoutForm" class="two-col-layout" novalidate>
        <div style="display:flex;flex-direction:column;gap:22px;">
          <!-- Alamat Pengiriman -->
          <div class="surface-card">
            <h2 style="font-size:1.12rem;margin-bottom:18px;display:flex;align-items:center;gap:10px;">
              <i data-lucide="map-pin" width="20" height="20" style="color:var(--primary);"></i>
              Informasi Penerima &amp; Alamat
            </h2>
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label" for="coName">Nama Penerima *</label>
                <input type="text" id="coName" class="form-control" placeholder="Nama lengkap penerima" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="coPhone">Nomor Telepon *</label>
                <input type="tel" id="coPhone" class="form-control" placeholder="08xxxxxxxxxx" required>
              </div>
              <div class="form-group full">
                <label class="form-label" for="coAddress">Alamat Lengkap *</label>
                <textarea id="coAddress" rows="3" class="form-control" placeholder="Nama jalan, nomor rumah, RT/RW, patokan" required></textarea>
              </div>
              <div class="form-group">
                <label class="form-label" for="coCity">Kota / Kabupaten *</label>
                <input type="text" id="coCity" class="form-control" placeholder="Contoh: Jakarta Selatan" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="coDistrict">Kecamatan *</label>
                <input type="text" id="coDistrict" class="form-control" placeholder="Contoh: Kebayoran Baru" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="coPostal">Kode Pos *</label>
                <input type="text" id="coPostal" class="form-control" placeholder="12160" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="coNote">Catatan Pesanan (Opsional)</label>
                <input type="text" id="coNote" class="form-control" placeholder="Misal: Titip di resepsionis">
              </div>
            </div>
          </div>

          <!-- Pengiriman -->
          <div class="surface-card">
            <h2 style="font-size:1.12rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
              <i data-lucide="truck" width="20" height="20" style="color:var(--primary);"></i>
              Metode Pengiriman
            </h2>
            <div class="option-grid" id="shippingOptions">
              <label class="option-card selected">
                <input type="radio" name="shipping" value="Reguler" data-cost="15000" checked>
                <div>
                  <strong style="display:block;font-size:0.9rem;">Reguler (2-4 Hari)</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">Rp15.000 &bull; JNE / SiCepat</span>
                </div>
              </label>
              <label class="option-card">
                <input type="radio" name="shipping" value="Express" data-cost="30000">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Express (1-2 Hari)</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">Rp30.000 &bull; Prioritas</span>
                </div>
              </label>
              <label class="option-card">
                <input type="radio" name="shipping" value="Same Day" data-cost="45000">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Same Day (Hari Ini)</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">Rp45.000 &bull; Instant Courier</span>
                </div>
              </label>
            </div>
          </div>

          <!-- Pembayaran -->
          <div class="surface-card">
            <h2 style="font-size:1.12rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
              <i data-lucide="credit-card" width="20" height="20" style="color:var(--primary);"></i>
              Metode Pembayaran (Simulasi UI)
            </h2>
            <div class="option-grid" id="paymentOptions">
              <label class="option-card selected">
                <input type="radio" name="payment" value="Virtual Account" checked>
                <div>
                  <strong style="display:block;font-size:0.9rem;">Virtual Account</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">BCA, Mandiri, BNI, BRI</span>
                </div>
              </label>
              <label class="option-card">
                <input type="radio" name="payment" value="E-Wallet">
                <div>
                  <strong style="display:block;font-size:0.9rem;">E-Wallet / QRIS</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">GoPay, OVO, DANA, ShopeePay</span>
                </div>
              </label>
              <label class="option-card">
                <input type="radio" name="payment" value="Transfer Bank">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Transfer Bank Manual</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">Verifikasi otomatis</span>
                </div>
              </label>
              <label class="option-card">
                <input type="radio" name="payment" value="COD">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Bayar di Tempat (COD)</strong>
                  <span style="font-size:0.78rem;color:var(--text-secondary);">Bayar tunai ke kurir</span>
                </div>
              </label>
            </div>
          </div>
        </div>

        <!-- Ringkasan Order -->
        <aside class="surface-card sticky-summary">
          <h3 style="font-size:1.12rem;margin-bottom:16px;">Ringkasan Pesanan</h3>
          <div id="checkoutItems" style="margin-bottom:16px;max-height:280px;overflow-y:auto;"></div>

          <div class="summary-row">
            <span>Subtotal Produk</span>
            <strong id="coSubtotal">Rp0</strong>
          </div>
          <div class="summary-row">
            <span>Diskon Voucher</span>
            <strong id="coDiscount" style="color:var(--success);">-Rp0</strong>
          </div>
          <div class="summary-row">
            <span>Ongkos Kirim</span>
            <strong id="coShipping">Rp15.000</strong>
          </div>
          <div class="summary-row summary-total">
            <span>Total Pembayaran</span>
            <strong id="coTotal">Rp0</strong>
          </div>

          <div style="margin-top:14px;padding:12px;border-radius:12px;background:var(--accent-soft);font-size:0.78rem;color:var(--secondary);display:flex;gap:8px;align-items:flex-start;">
            <i data-lucide="refresh-cw" width="16" height="16" style="color:var(--accent);flex-shrink:0;margin-top:2px;"></i>
            <span>Order yang dibuat otomatis masuk antrean sinkronisasi <strong>Inventory Management System</strong>.</span>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;margin-top:18px;">
            Buat Pesanan <i data-lucide="check-circle-2" width="18" height="18"></i>
          </button>
        </aside>
      </form>
    </div>
  </main>

  <!-- Modal Sukses Pesanan -->
  <div class="modal-backdrop" id="orderSuccessModal">
    <div class="modal-box">
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(46,173,103,0.14);color:var(--success);display:grid;place-items:center;margin:0 auto 16px;">
        <i data-lucide="check" width="32" height="32"></i>
      </div>
      <h2 style="font-size:1.45rem;margin-bottom:8px;">Pesanan Berhasil Dibuat!</h2>
      <p style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:18px;">
        Terima kasih sudah berbelanja di SHOPLIFE. Order kamu telah ditandai untuk dikirim ke sistem inventory.
      </p>
      <div style="background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:14px;margin-bottom:22px;text-align:left;font-size:0.86rem;">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
          <span style="color:var(--text-secondary);">Nomor Pesanan</span>
          <strong id="modalOrderId" style="color:var(--primary);">#SHP-000000</strong>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
          <span style="color:var(--text-secondary);">Total Pembayaran</span>
          <strong id="modalOrderTotal">Rp0</strong>
        </div>
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--text-secondary);">Status Sync Inventory</span>
          <span class="status-badge status-waiting">Menunggu Sinkronisasi</span>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <a href="integration.php" class="btn btn-soft">Lihat Sync</a>
        <a href="orders.php" class="btn btn-primary">Lihat Pesanan</a>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/checkout.js"></script>
</body>
</html>