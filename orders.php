<?php
require_once __DIR__ . '/config/auth.php';
require_auth();
?>
<?php
$currentPage = 'orders';
require_once __DIR__ . '/data/products.php';

$productBySku = [];
$productById = [];
foreach ($products as $p) {
    $productBySku[(string) $p['sku']] = $p;
    $productById[(int) $p['id']] = $p;
}

$fallbackOrders = [
    [
        'id' => 'SHP-884120',
        'date' => '18 Nov 2026',
        'customer' => 'Alya Rahmawati',
        'shipping' => 'Express',
        'payment' => 'Virtual Account',
        'status' => 'Dikirim',
        'sync_status' => 'Tersinkronisasi',
        'total' => 578000,
        'items' => [
            ['name' => 'Oversized Premium T-Shirt', 'sku' => 'TS-OVR-022', 'qty' => 1, 'price' => 129000, 'image' => $productBySku['TS-OVR-022']['image'] ?? ''],
            ['name' => 'Classic Sneakers Low', 'sku' => 'SN-CLS-008', 'qty' => 1, 'price' => 449000, 'image' => $productBySku['SN-CLS-008']['image'] ?? '']
        ]
    ],
    [
        'id' => 'SHP-883904',
        'date' => '15 Nov 2026',
        'customer' => 'Alya Rahmawati',
        'shipping' => 'Reguler',
        'payment' => 'E-Wallet',
        'status' => 'Dikemas',
        'sync_status' => 'Tersinkronisasi',
        'total' => 279000,
        'items' => [
            ['name' => 'Casual Heavyweight Hoodie', 'sku' => 'HD-PRM-001', 'qty' => 1, 'price' => 279000, 'image' => $productBySku['HD-PRM-001']['image'] ?? '']
        ]
    ],
    [
        'id' => 'SHP-882411',
        'date' => '10 Nov 2026',
        'customer' => 'Alya Rahmawati',
        'shipping' => 'Reguler',
        'payment' => 'Transfer Bank',
        'status' => 'Selesai',
        'sync_status' => 'Tersinkronisasi',
        'total' => 329000,
        'items' => [
            ['name' => 'Minimalist Backpack', 'sku' => 'AK-TSK-019', 'qty' => 1, 'price' => 329000, 'image' => $productBySku['AK-TSK-019']['image'] ?? '']
        ]
    ],
    [
        'id' => 'SHP-881002',
        'date' => '06 Nov 2026',
        'customer' => 'Alya Rahmawati',
        'shipping' => 'Reguler',
        'payment' => 'COD',
        'status' => 'Menunggu Pembayaran',
        'sync_status' => 'Pesanan Baru',
        'total' => 179000,
        'items' => [
            ['name' => 'Slim Leather Wallet', 'sku' => 'WLT-007', 'qty' => 1, 'price' => 179000, 'image' => $productBySku['WLT-007']['image'] ?? '']
        ]
    ],
    [
        'id' => 'SHP-879512',
        'date' => '01 Nov 2026',
        'customer' => 'Alya Rahmawati',
        'shipping' => 'Same Day',
        'payment' => 'E-Wallet',
        'status' => 'Dibatalkan',
        'sync_status' => 'Gagal Sinkronisasi',
        'total' => 89000,
        'items' => [
            ['name' => 'Premium Cotton Cap', 'sku' => 'AK-TPB-011', 'qty' => 1, 'price' => 89000, 'image' => $productBySku['AK-TPB-011']['image'] ?? '']
        ]
    ]
];

$indoMonths = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];

$formatIndoDate = static function (?string $raw) use ($indoMonths): string {
    if ($raw === null || trim($raw) === '') {
        return '-';
    }
    try {
        $dt = (new DateTimeImmutable($raw))->setTimezone(new DateTimeZone('Asia/Jakarta'));
        return $dt->format('d') . ' ' . $indoMonths[(int) $dt->format('n')] . ' ' . $dt->format('Y');
    } catch (Throwable $e) {
        return $raw;
    }
};

$ordersSource = 'fallback';
$orders = $fallbackOrders;

if (function_exists('ec_supabase')) {
    $ordersRes = ec_supabase('GET', 'orders?select=*&order=order_date.desc.nullslast,created_at.desc');
    if (!empty($ordersRes['ok']) && is_array($ordersRes['data'])) {
        $itemsRes = ec_supabase('GET', 'order_items?select=*&order=id.asc');
        $itemsByOrderId = [];
        if (!empty($itemsRes['ok']) && is_array($itemsRes['data'])) {
            foreach ($itemsRes['data'] as $it) {
                if (!is_array($it)) {
                    continue;
                }
                $oid = (string) ($it['order_id'] ?? '');
                if ($oid !== '') {
                    $itemsByOrderId[$oid][] = $it;
                }
            }
        }

        $liveOrders = [];
        foreach ($ordersRes['data'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $oid = (string) ($row['id'] ?? '');
            $orderCode = (string) ($row['order_code'] ?? $row['code'] ?? $oid);
            $rawItems = $itemsByOrderId[$oid] ?? [];
            $mappedItems = [];

            foreach ($rawItems as $it) {
                $sku = (string) ($it['sku'] ?? '');
                $pid = isset($it['product_id']) ? (int) $it['product_id'] : 0;
                $prod = $productBySku[$sku] ?? ($productById[$pid] ?? null);
                $qty = (int) ($it['quantity'] ?? $it['qty'] ?? 1);
                if ($qty <= 0) {
                    $qty = 1;
                }

                $unitPrice = null;
                foreach (['unit_price', 'price'] as $pk) {
                    if (array_key_exists($pk, $it) && $it[$pk] !== null) {
                        $unitPrice = (int) round((float) $it[$pk]);
                        break;
                    }
                }
                if ($unitPrice === null && array_key_exists('subtotal', $it) && $it['subtotal'] !== null) {
                    $unitPrice = (int) round((float) $it['subtotal'] / $qty);
                }
                if ($unitPrice === null) {
                    $unitPrice = (int) ($prod['price'] ?? 0);
                }

                $img = (string) ($it['image_url'] ?? $it['image'] ?? ($prod['image'] ?? ''));
                $mappedItems[] = [
                    'name'  => (string) ($it['product_name'] ?? $it['name'] ?? ($prod['name'] ?? $sku)),
                    'sku'   => $sku,
                    'qty'   => $qty,
                    'price' => $unitPrice,
                    'image' => $img,
                ];
            }

            $liveOrders[] = [
                'id'          => $orderCode,
                'db_id'       => $oid,
                'date'        => $formatIndoDate((string) ($row['order_date'] ?? $row['created_at'] ?? '')),
                'customer'    => (string) ($row['customer_name'] ?? 'Pelanggan'),
                'shipping'    => (string) ($row['shipping_method'] ?? 'Reguler'),
                'payment'     => (string) ($row['payment_method'] ?? 'Virtual Account'),
                'status'      => (string) ($row['status'] ?? 'Menunggu Pembayaran'),
                'sync_status' => (string) ($row['sync_status'] ?? 'Pesanan Baru'),
                'total'       => (int) round((float) ($row['total_amount'] ?? $row['subtotal'] ?? 0)),
                'items'       => $mappedItems,
            ];
        }

        $orders = $liveOrders;
        $ordersSource = 'supabase';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya — SHOPLIFE</title>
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
        <a href="account.php">Akun</a>
        <i data-lucide="chevron-right" width="14" height="14"></i>
        <strong style="color:var(--secondary);">Pesanan Saya</strong>
      </nav>
      <h1 class="page-title">Riwayat Pesanan</h1>
      <p class="section-subtitle">Pantau seluruh status transaksi dari pembayaran hingga paket diterima.</p>
      <span style="display:inline-block;margin-top:8px;font-size:0.78rem;color:var(--text-secondary);">
        Sumber data: <strong><?= $ordersSource === 'supabase' ? 'Supabase Live' : 'Fallback Lokal' ?></strong>
      </span>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div class="filter-tabs" id="orderStatusTabs" style="margin-bottom:24px;">
        <button class="filter-tab active" data-status="Semua">Semua</button>
        <button class="filter-tab" data-status="Menunggu Pembayaran">Menunggu Pembayaran</button>
        <button class="filter-tab" data-status="Diproses">Diproses</button>
        <button class="filter-tab" data-status="Dikemas">Dikemas</button>
        <button class="filter-tab" data-status="Dikirim">Dikirim</button>
        <button class="filter-tab" data-status="Selesai">Selesai</button>
        <button class="filter-tab" data-status="Dibatalkan">Dibatalkan</button>
      </div>

      <div id="ordersList"></div>
    </div>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>
    window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.SHOPLIFE_DUMMY_ORDERS = <?= json_encode($orders, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.SHOPLIFE_ORDERS_SOURCE = <?= json_encode($ordersSource, JSON_UNESCAPED_UNICODE) ?>;
  </script>
  <script src="assets/js/app.js"></script>
  <script>
    (() => {
      const fmt = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');
      const esc = (v) => String(v ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

      const savedOrders = JSON.parse(localStorage.getItem('shoplife_orders_v1') || '[]');
      const dbOrders = Array.isArray(window.SHOPLIFE_DUMMY_ORDERS) ? window.SHOPLIFE_DUMMY_ORDERS : [];
      const dbIds = new Set(dbOrders.map((o) => String(o.id)));
      const localOnlyOrders = Array.isArray(savedOrders)
        ? savedOrders.filter((o) => o && !dbIds.has(String(o.id)))
        : [];
      const allOrders = [...localOnlyOrders, ...dbOrders];
      const listEl = document.getElementById('ordersList');
      let currentStatus = 'Semua';

      const statusClass = (st) => ({
        'Menunggu Pembayaran': 'status-waiting',
        'Diproses': 'status-process',
        'Dikemas': 'status-packed',
        'Dikirim': 'status-shipped',
        'Selesai': 'status-done',
        'Dibatalkan': 'status-cancel'
      }[st] || 'status-process');

      const render = () => {
        const filtered = currentStatus === 'Semua'
          ? allOrders
          : allOrders.filter((o) => o.status === currentStatus);

        if (filtered.length === 0) {
          listEl.innerHTML = `<div class="surface-card" style="text-align:center;padding:48px;">Belum ada pesanan dengan status <strong>${esc(currentStatus)}</strong>.</div>`;
          return;
        }

        listEl.innerHTML = filtered.map((order) => `
          <article class="order-card">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding-bottom:14px;border-bottom:1px solid var(--border);margin-bottom:14px;">
              <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <strong style="font-family:var(--font-heading);color:var(--secondary);">#${esc(order.id)}</strong>
                <span style="font-size:0.82rem;color:var(--text-secondary);">${esc(order.date)} &bull; ${esc(order.shipping)} &bull; ${esc(order.payment)}</span>
              </div>
              <span class="status-badge ${statusClass(order.status)}">${esc(order.status)}</span>
            </div>

            <div style="display:flex;flex-direction:column;gap:12px;">
              ${(Array.isArray(order.items) ? order.items : []).map((item) => `
                <div style="display:flex;align-items:center;gap:14px;">
                  ${item.image
                    ? `<img src="${esc(item.image)}" alt="${esc(item.name)}" style="width:60px;height:64px;border-radius:12px;object-fit:cover;background:var(--neutral-accent-light);">`
                    : `<div style="width:60px;height:64px;border-radius:12px;background:var(--neutral-accent-light);"></div>`}
                  <div style="flex:1;">
                    <strong style="font-size:0.92rem;color:var(--secondary);display:block;">${esc(item.name)}</strong>
                    <span style="font-size:0.78rem;color:var(--text-secondary);">SKU: ${esc(item.sku)} &bull; ${esc(item.qty)} barang x ${fmt(item.price)}</span>
                  </div>
                </div>
              `).join('')}
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
              <div>
                <span style="font-size:0.78rem;color:var(--text-secondary);display:block;">Total Belanja</span>
                <strong style="font-family:var(--font-heading);font-size:1.1rem;color:var(--primary);">${fmt(order.total)}</strong>
              </div>
              <div style="display:flex;gap:10px;">
                <a href="integration.php" class="btn btn-soft" style="padding:8px 16px;font-size:0.82rem;">Status Sync: ${esc(order.sync_status || 'Tersinkronisasi')}</a>
                <a href="category.php?cat=all" class="btn btn-secondary" style="padding:8px 16px;font-size:0.82rem;">Beli Lagi</a>
              </div>
            </div>
          </article>
        `).join('');
      };

      document.querySelectorAll('#orderStatusTabs .filter-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('#orderStatusTabs .filter-tab').forEach((b) => b.classList.remove('active'));
          btn.classList.add('active');
          currentStatus = btn.dataset.status;
          render();
        });
      });

      render();
    })();
  </script>
</body>
</html>