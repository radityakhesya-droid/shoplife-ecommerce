<?php
require_once __DIR__ . '/config/auth.php';
require_admin();
?>
<?php
$currentPage = 'integration';
require_once __DIR__ . '/data/products.php';
require_once __DIR__ . '/data/mock-inventory.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Integrasi Inventory — SHOPLIFE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/integration.css">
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
        <strong style="color:var(--secondary);">Integrasi Inventory</strong>
      </nav>
      <div class="int-header-bar">
        <div>
          <h1 class="page-title">Integration Dashboard</h1>
          <p class="section-subtitle">Monitoring &amp; sinkronisasi live SKU, stok gudang, dan pesanan dengan InventaPro Warehouse OS.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <button type="button" id="refreshStatusBtn" class="btn btn-soft">
            <i data-lucide="rotate-cw" width="16" height="16"></i> Refresh Status
          </button>
          <button type="button" id="syncAllBtn" class="btn btn-primary">
            <i data-lucide="refresh-cw" width="16" height="16"></i> Sinkronkan Semua
          </button>
        </div>
      </div>
    </div>
  </section>

  <main class="section" style="padding-top:32px;">
    <div class="container">
      <!-- KPI Cards -->
      <div class="int-kpi-grid">
        <div class="int-kpi-card">
          <div class="int-kpi-top">
            <span>Status Koneksi</span>
            <span class="int-kpi-icon"><i data-lucide="plug-zap" width="18" height="18"></i></span>
          </div>
          <div style="margin-bottom:6px;">
            <span id="connStatusBadge" class="status-badge status-waiting">
              <span class="status-dot"></span> Memeriksa...
            </span>
          </div>
          <div class="int-kpi-sub" id="connStatusSub"><?= htmlspecialchars($inventoryConfig['system_name']) ?></div>
        </div>

        <div class="int-kpi-card">
          <div class="int-kpi-top">
            <span>Total Produk &amp; SKU</span>
            <span class="int-kpi-icon"><i data-lucide="boxes" width="18" height="18"></i></span>
          </div>
          <div class="int-kpi-value" id="kpiTotalSku"><?= count($products) ?> SKU</div>
          <div class="int-kpi-sub" id="kpiMappedSub">Memuat pemetaan SKU gudang...</div>
        </div>

        <div class="int-kpi-card">
          <div class="int-kpi-top">
            <span>Stok Tersinkronisasi</span>
            <span class="int-kpi-icon"><i data-lucide="check-circle-2" width="18" height="18"></i></span>
          </div>
          <div class="int-kpi-value" id="kpiSyncedRate">-</div>
          <div class="int-kpi-sub" id="kpiMismatchNote">Memeriksa selisih stok...</div>
        </div>

        <div class="int-kpi-card">
          <div class="int-kpi-top">
            <span>Sinkronisasi Terakhir</span>
            <span class="int-kpi-icon"><i data-lucide="clock" width="18" height="18"></i></span>
          </div>
          <div class="int-kpi-value" id="kpiLastSync" style="font-size:1.05rem;">Memuat...</div>
          <div class="int-kpi-sub" id="kpiFreqSub">Preferensi sinkronisasi dimuat</div>
        </div>
      </div>

      <!-- Integration Flow Visualization -->
      <div class="flow-diagram" aria-label="Alur Integrasi Inventory">
        <div class="flow-node active">
          <div class="flow-node-icon"><i data-lucide="store" width="19" height="19"></i></div>
          <strong>E-Commerce</strong>
          <span>SHOPLIFE Supabase</span>
        </div>
        <div class="flow-arrow"><i data-lucide="arrow-right" width="20" height="20"></i></div>
        <div class="flow-node active">
          <div class="flow-node-icon"><i data-lucide="package-check" width="19" height="19"></i></div>
          <strong>Product Sync</strong>
          <span>SKU Mapping Live</span>
        </div>
        <div class="flow-arrow"><i data-lucide="arrow-right" width="20" height="20"></i></div>
        <div class="flow-node active">
          <div class="flow-node-icon"><i data-lucide="warehouse" width="19" height="19"></i></div>
          <strong>Inventory System</strong>
          <span>InventaPro Master</span>
        </div>
        <div class="flow-arrow"><i data-lucide="arrow-right" width="20" height="20"></i></div>
        <div class="flow-node active">
          <div class="flow-node-icon"><i data-lucide="database-zap" width="19" height="19"></i></div>
          <strong>Stock Update</strong>
          <span>PHP API Bridge</span>
        </div>
        <div class="flow-arrow"><i data-lucide="arrow-right" width="20" height="20"></i></div>
        <div class="flow-node active">
          <div class="flow-node-icon"><i data-lucide="shopping-bag" width="19" height="19"></i></div>
          <strong>Order Sync</strong>
          <span>Auto Deduct Flow</span>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="int-tabs">
        <button class="int-tab-btn active" data-int-tab="products"><i data-lucide="layers" width="16" height="16"></i> Sinkronisasi Produk</button>
        <button class="int-tab-btn" data-int-tab="stock"><i data-lucide="bar-chart-3" width="16" height="16"></i> Sinkronisasi Stok</button>
        <button class="int-tab-btn" data-int-tab="orders"><i data-lucide="receipt" width="16" height="16"></i> Sinkronisasi Pesanan</button>
        <button class="int-tab-btn" data-int-tab="logs"><i data-lucide="activity" width="16" height="16"></i> Log Aktivitas</button>
        <button class="int-tab-btn" data-int-tab="settings"><i data-lucide="sliders" width="16" height="16"></i> Pengaturan</button>
      </div>

      <!-- Panel 1: Product Sync -->
      <section class="int-panel active" id="int-products">
        <div class="table-wrap">
          <table class="int-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th>Stok E-Commerce</th>
                <th>Stok Inventory</th>
                <th>Status Sync</th>
                <th>Last Sync</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="productSyncBody"></tbody>
          </table>
        </div>
      </section>

      <!-- Panel 2: Stock Sync -->
      <section class="int-panel" id="int-stock">
        <div id="stockAlertBanner" class="stock-alert-banner" style="display:none;">
          <div style="display:flex;align-items:center;gap:12px;">
            <i data-lucide="alert-triangle" width="22" height="22"></i>
            <div>
              <strong style="display:block;">Stok produk berbeda dengan sistem inventory.</strong>
              <span style="font-size:0.82rem;">InventaPro adalah sumber utama stok. Klik sinkronkan untuk menyamakan stok storefront di Supabase.</span>
            </div>
          </div>
          <button type="button" class="btn btn-primary" id="syncMismatchStockBtn" style="padding:9px 18px;font-size:0.84rem;">
            Sinkronkan Semua Selisih
          </button>
        </div>

        <div class="stock-compare-grid" id="stockCompareGrid"></div>
      </section>

      <!-- Panel 3: Order Sync -->
      <section class="int-panel" id="int-orders">
        <div class="table-wrap">
          <table class="int-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>SKU</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status Sync</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="orderSyncBody"></tbody>
          </table>
        </div>
      </section>

      <!-- Panel 4: Activity Log -->
      <section class="int-panel" id="int-logs">
        <div class="table-wrap">
          <table class="int-table">
            <thead>
              <tr>
                <th>Timestamp</th>
                <th>Aktivitas</th>
                <th>Detail</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="activityLogBody"></tbody>
          </table>
        </div>
      </section>

      <!-- Panel 5: Settings -->
      <section class="int-panel" id="int-settings">
        <div class="two-col-layout">
          <div class="surface-card">
            <h3 style="font-size:1.1rem;margin-bottom:16px;">Konfigurasi Koneksi Backend</h3>
            <form id="intSettingsForm" class="form-grid">
              <div class="form-group full">
                <label class="form-label">Inventory System URL (dari .env)</label>
                <input type="url" id="apiUrlInput" class="form-control" value="<?= htmlspecialchars($inventoryConfig['api_url']) ?>" readonly>
              </div>
              <div class="form-group full">
                <label class="form-label">API Token (Disembunyikan &amp; Aman di Server)</label>
                <input type="text" id="apiKeyInput" class="form-control" value="<?= htmlspecialchars($inventoryConfig['api_key_masked']) ?>" readonly>
              </div>
              <div class="form-group">
                <label class="form-label">Store ID</label>
                <input type="text" id="storeIdInput" class="form-control" value="<?= htmlspecialchars($inventoryConfig['store_id']) ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Sync Frequency</label>
                <select id="syncFrequencySelect" class="form-control">
                  <option value="realtime" <?= $inventoryConfig['frequency'] === 'realtime' ? 'selected' : '' ?>>Manual / Realtime saat aksi</option>
                  <option value="15m" <?= $inventoryConfig['frequency'] === '15m' ? 'selected' : '' ?>>Setiap 15 Menit</option>
                  <option value="1h" <?= $inventoryConfig['frequency'] === '1h' ? 'selected' : '' ?>>Setiap 1 Jam</option>
                  <option value="manual" <?= $inventoryConfig['frequency'] === 'manual' ? 'selected' : '' ?>>Manual</option>
                </select>
              </div>
              <div class="form-group full">
                <span style="font-size:0.78rem;color:var(--text-secondary);display:block;margin-bottom:10px;">
                  URL &amp; token dikelola di file <code>.env</code> server-side sehingga tidak terekspos ke browser.
                </span>
                <button type="submit" id="saveSettingsBtn" class="btn btn-primary" style="width:fit-content;">Simpan Konfigurasi</button>
              </div>
            </form>
          </div>

          <div class="surface-card">
            <h3 style="font-size:1.1rem;margin-bottom:10px;">Opsi Sinkronisasi Live</h3>
            <div class="switch-row">
              <div>
                <strong style="display:block;font-size:0.9rem;">Sync Products</strong>
                <span style="font-size:0.78rem;color:var(--text-secondary);">Pantau pemetaan SKU storefront &amp; gudang</span>
              </div>
              <label class="switch"><input type="checkbox" id="optSyncProducts" <?= $inventoryConfig['sync_products'] ? 'checked' : '' ?>><span class="slider"></span></label>
            </div>
            <div class="switch-row">
              <div>
                <strong style="display:block;font-size:0.9rem;">Sync Stock</strong>
                <span style="font-size:0.78rem;color:var(--text-secondary);">Jadikan InventaPro sumber stok utama</span>
              </div>
              <label class="switch"><input type="checkbox" id="optSyncStock" <?= $inventoryConfig['sync_stock'] ? 'checked' : '' ?>><span class="slider"></span></label>
            </div>
            <div class="switch-row">
              <div>
                <strong style="display:block;font-size:0.9rem;">Sync Orders</strong>
                <span style="font-size:0.78rem;color:var(--text-secondary);">Izinkan pengiriman pesanan ke gudang</span>
              </div>
              <label class="switch"><input type="checkbox" id="optSyncOrders" <?= $inventoryConfig['sync_orders'] ? 'checked' : '' ?>><span class="slider"></span></label>
            </div>
            <div class="switch-row" style="border-bottom:none;">
              <div>
                <strong style="display:block;font-size:0.9rem;">Sync Price</strong>
                <span style="font-size:0.78rem;color:var(--text-secondary);">Matikan agar harga promo toko tidak tertimpa</span>
              </div>
              <label class="switch"><input type="checkbox" id="optSyncPrice" <?= $inventoryConfig['sync_price'] ? 'checked' : '' ?>><span class="slider"></span></label>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>
    window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  </script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/integration.js"></script>
</body>
</html>