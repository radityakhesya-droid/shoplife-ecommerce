<?php
require_once __DIR__ . '/config/auth.php';
$currentPage = 'login';
$activeTab = (($_GET['tab'] ?? '') === 'register') ? 'register' : 'login';

$next = trim((string) ($_GET['next'] ?? 'index.php'));
if ($next === '' || str_starts_with($next, 'http://') || str_starts_with($next, 'https://')) {
    $next = 'index.php';
}

if (is_logged_in()) {
    header('Location: ' . $next);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk &amp; Daftar — SHOPLIFE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      background: var(--bg, #f8f9fa);
    }
    .auth-brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      text-decoration: none;
      font-weight: 800;
      font-size: 1.4rem;
      letter-spacing: 0.04em;
      color: var(--secondary, #1e293b);
    }
    .auth-brand-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: var(--primary, #ff5722);
      display: inline-block;
    }
    .auth-brand span:last-child { color: var(--primary, #ff5722); }
    .auth-wrap { width: 100%; max-width: 440px; }
    .auth-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 20px; }
    .auth-tab { padding: 10px; border: 1px solid var(--border); border-radius: 12px; background: #fff; font-weight: 600; cursor: pointer; color: var(--text-secondary); }
    .auth-tab.active { background: var(--secondary); color: #fff; border-color: var(--secondary); }
    .auth-msg { display: none; padding: 12px 14px; border-radius: 10px; font-size: 0.85rem; margin-bottom: 16px; }
    .auth-msg.error { display: block; background: rgba(231, 76, 60, 0.12); color: #c0392b; border: 1px solid rgba(231, 76, 60, 0.25); }
    .auth-msg.success { display: block; background: rgba(46, 173, 103, 0.12); color: #1e8449; border: 1px solid rgba(46, 173, 103, 0.25); }
    .auth-panel { display: none; }
    .auth-panel.active { display: block; }
    .auth-back { display: block; text-align: center; margin-top: 18px; font-size: 0.85rem; color: var(--text-secondary); text-decoration: none; }
    .auth-back:hover { color: var(--primary); }
  </style>
</head>
<body>
  <a href="index.php" class="auth-brand" title="Kembali ke Beranda">
    <span class="auth-brand-icon"></span>
    <span>SHOP</span><span>LIFE</span>
  </a>

  <div class="auth-wrap surface-card">
    <div style="text-align:center;margin-bottom:20px;">
      <h1 style="font-size:1.45rem;margin-bottom:6px;">Selamat Datang di SHOPLIFE</h1>
      <p style="font-size:0.86rem;color:var(--text-secondary);">Masuk atau daftar akun untuk berbelanja dan memantau pesanan.</p>
    </div>

    <div class="auth-tabs">
      <button type="button" class="auth-tab <?= $activeTab === 'login' ? 'active' : '' ?>" data-auth-tab="login">Masuk</button>
      <button type="button" class="auth-tab <?= $activeTab === 'register' ? 'active' : '' ?>" data-auth-tab="register">Daftar</button>
    </div>

    <div id="authMessage" class="auth-msg"></div>

    <!-- Form Login -->
    <form id="loginForm" class="auth-panel <?= $activeTab === 'login' ? 'active' : '' ?>" novalidate>
      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" for="loginEmail">Email</label>
        <input type="email" id="loginEmail" class="form-control" placeholder="nama@email.com" required>
      </div>
      <div class="form-group" style="margin-bottom:18px;">
        <label class="form-label" for="loginPassword">Password</label>
        <input type="password" id="loginPassword" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
    </form>

    <!-- Form Register -->
    <form id="registerForm" class="auth-panel <?= $activeTab === 'register' ? 'active' : '' ?>" novalidate>
      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" for="regName">Nama Lengkap</label>
        <input type="text" id="regName" class="form-control" placeholder="Nama lengkap kamu" required>
      </div>
      <div class="form-group" style="margin-bottom:14px;">
        <label class="form-label" for="regEmail">Email</label>
        <input type="email" id="regEmail" class="form-control" placeholder="nama@email.com" required>
      </div>
      <div class="form-group" style="margin-bottom:18px;">
        <label class="form-label" for="regPassword">Password</label>
        <input type="password" id="regPassword" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Buat Akun</button>
    </form>

    <a href="index.php" class="auth-back">&larr; Kembali ke Beranda</a>
  </div>

  <?php include __DIR__ . '/components/toast.php'; ?>

  <script>
    (() => {
      const nextUrl = <?= json_encode($next, JSON_UNESCAPED_SLASHES) ?>;
      const msgEl = document.getElementById('authMessage');

      const showMsg = (text, type = 'error') => {
        msgEl.textContent = text;
        msgEl.className = 'auth-msg ' + type;
      };

      document.querySelectorAll('.auth-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.auth-tab').forEach((b) => b.classList.remove('active'));
          document.querySelectorAll('.auth-panel').forEach((p) => p.classList.remove('active'));
          btn.classList.add('active');
          document.getElementById(btn.dataset.authTab + 'Form')?.classList.add('active');
          msgEl.className = 'auth-msg';
        });
      });

      document.getElementById('loginForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;
        if (!email || !password) return showMsg('Email dan password wajib diisi.');

        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
        try {
          const res = await fetch('api/auth.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password }),
          });
          const data = await res.json();
          if (!res.ok || !data.ok) return showMsg(data.error || 'Login gagal.');
          window.location.href = nextUrl;
        } catch (err) {
          showMsg('Gagal terhubung ke server: ' + err.message);
        } finally {
          btn.disabled = false;
          btn.textContent = 'Masuk';
        }
      });

      document.getElementById('registerForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const full_name = document.getElementById('regName').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value;
        if (!full_name || !email || password.length < 6) {
          return showMsg('Nama, email, dan password minimal 6 karakter wajib diisi.');
        }

        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'Mendaftarkan...';
        try {
          const res = await fetch('api/auth.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ full_name, email, password }),
          });
          const data = await res.json();
          if (!res.ok || !data.ok) return showMsg(data.error || 'Registrasi gagal.');
          if (data.auto_login) {
            window.location.href = nextUrl;
          } else {
            showMsg(data.message || 'Akun berhasil dibuat. Silakan login.', 'success');
          }
        } catch (err) {
          showMsg('Gagal terhubung ke server: ' + err.message);
        } finally {
          btn.disabled = false;
          btn.textContent = 'Buat Akun';
        }
      });

      if (window.lucide) lucide.createIcons();
    })();
  </script>
</body>
</html>