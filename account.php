<?php
require_once __DIR__ . '/config/auth.php';
$user = require_auth();
$currentPage = 'account';
require_once __DIR__ . '/data/products.php';

$fullName = trim((string) ($user['full_name'] ?? 'Pengguna'));
$email    = trim((string) ($user['email'] ?? ''));
$role     = ($user['role'] ?? 'customer') === 'admin' ? 'Admin' : 'Member';

$words = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY);
$initials = '';
if (!empty($words)) {
    $initials .= mb_strtoupper(mb_substr($words[0], 0, 1));
    if (count($words) > 1) {
        $initials .= mb_strtoupper(mb_substr($words[1], 0, 1));
    }
}
if ($initials === '') {
    $initials = 'SL';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akun Saya — SHOPLIFE</title>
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
        <strong style="color:var(--secondary);">Akun Saya</strong>
      </nav>
      <h1 class="page-title">Akun Pelanggan</h1>
      <p class="section-subtitle">Kelola profil, alamat pengiriman, wishlist, dan pantau pesananmu.</p>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div class="account-layout">
        <!-- Sidebar Akun -->
        <aside class="surface-card">
          <div style="display:flex;align-items:center;gap:14px;padding-bottom:18px;margin-bottom:14px;border-bottom:1px solid var(--border);">
            <div style="width:52px;height:52px;border-radius:16px;background:var(--primary);color:var(--white);display:grid;place-items:center;font-family:var(--font-heading);font-weight:800;font-size:1.2rem;flex-shrink:0;">
              <?= htmlspecialchars($initials) ?>
            </div>
            <div style="min-width:0;">
              <strong style="display:block;font-size:0.98rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($fullName) ?></strong>
              <span style="font-size:0.78rem;color:var(--text-secondary);"><?= htmlspecialchars($role) ?> &bull; <?= htmlspecialchars($email) ?></span>
            </div>
          </div>

          <div class="account-menu">
            <button type="button" class="account-menu-btn active" data-acc-tab="profil">
              <i data-lucide="user" width="18" height="18"></i> Profil Saya
            </button>
            <a href="orders.php" class="account-menu-btn">
              <i data-lucide="package" width="18" height="18"></i> Pesanan Saya
            </a>
            <a href="wishlist.php" class="account-menu-btn">
              <i data-lucide="heart" width="18" height="18"></i> Wishlist
            </a>
            <button type="button" class="account-menu-btn" data-acc-tab="alamat">
              <i data-lucide="map-pin" width="18" height="18"></i> Alamat Tersimpan
            </button>
            <button type="button" class="account-menu-btn" data-acc-tab="pengaturan">
              <i data-lucide="settings" width="18" height="18"></i> Pengaturan
            </button>
            <button type="button" id="logoutBtn" class="account-menu-btn" style="color:#c0392b;margin-top:8px;border-top:1px solid var(--border);padding-top:14px;">
              <i data-lucide="log-out" width="18" height="18"></i> Keluar (Logout)
            </button>
          </div>
        </aside>

        <!-- Konten Akun -->
        <section>
          <!-- Tab Profil -->
          <div class="surface-card acc-panel" id="panel-profil">
            <h2 style="font-size:1.2rem;margin-bottom:6px;">Profil Saya</h2>
            <p class="section-subtitle" style="margin-bottom:22px;">Informasi akun yang sedang aktif dari Supabase Auth.</p>

            <form id="profileForm" class="form-grid">
              <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($fullName) ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($email) ?>" readonly>
              </div>
              <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="tel" class="form-control" placeholder="08xxxxxxxxxx">
              </div>
              <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control">
              </div>
              <div class="form-group full" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="width:fit-content;">Simpan Perubahan</button>
              </div>
            </form>
          </div>

          <!-- Tab Alamat -->
          <div class="surface-card acc-panel" id="panel-alamat" style="display:none;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
              <div>
                <h2 style="font-size:1.2rem;">Alamat Pengiriman</h2>
                <p class="section-subtitle">Kelola alamat utama untuk mempercepat checkout.</p>
              </div>
              <button type="button" class="btn btn-outline" style="padding:9px 16px;font-size:0.84rem;" onclick="alert('Prototype UI: Form tambah alamat baru.')">+ Tambah Alamat</button>
            </div>

            <div class="order-card" style="border-color:var(--primary);background:#FFF9F6;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                <strong>Rumah Utama &bull; <?= htmlspecialchars($fullName) ?></strong>
                <span class="status-badge status-shipped">Utama</span>
              </div>
              <p style="font-size:0.88rem;color:var(--text-secondary);">
                Belum ada alamat tersimpan. Kamu bisa mengisi alamat langsung saat checkout.
              </p>
            </div>
          </div>

          <!-- Tab Pengaturan -->
          <div class="surface-card acc-panel" id="panel-pengaturan" style="display:none;">
            <h2 style="font-size:1.2rem;margin-bottom:6px;">Pengaturan Akun</h2>
            <p class="section-subtitle" style="margin-bottom:18px;">Atur preferensi notifikasi dan keamanan akun.</p>

            <div style="display:flex;flex-direction:column;gap:14px;">
              <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;border:1px solid var(--border);border-radius:14px;cursor:pointer;">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Notifikasi Status Pesanan</strong>
                  <span style="font-size:0.8rem;color:var(--text-secondary);">Kirim pembaruan saat paket dikemas dan dikirim</span>
                </div>
                <input type="checkbox" checked style="width:18px;height:18px;accent-color:var(--primary);">
              </label>

              <label style="display:flex;align-items:center;justify-content:space-between;padding:14px;border:1px solid var(--border);border-radius:14px;cursor:pointer;">
                <div>
                  <strong style="display:block;font-size:0.9rem;">Info Flash Sale &amp; Voucher</strong>
                  <span style="font-size:0.8rem;color:var(--text-secondary);">Dapatkan info diskon eksklusif lebih awal</span>
                </div>
                <input type="checkbox" checked style="width:18px;height:18px;accent-color:var(--primary);">
              </label>
            </div>
          </div>
        </section>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="assets/js/app.js"></script>
  <script>
    document.querySelectorAll('[data-acc-tab]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-acc-tab]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.acc-panel').forEach((p) => p.style.display = 'none');
        document.getElementById('panel-' + btn.dataset.accTab).style.display = 'block';
      });
    });

    document.getElementById('profileForm')?.addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Perubahan profil berhasil disimpan (simulasi frontend).');
    });

    document.getElementById('logoutBtn')?.addEventListener('click', async () => {
      if (!confirm('Yakin ingin keluar dari akun?')) return;
      try {
        await fetch('api/auth.php?action=logout', { method: 'POST' });
        window.location.href = 'login.php';
      } catch (err) {
        alert('Gagal logout: ' + err.message);
      }
    });
  </script>
</body>
</html>