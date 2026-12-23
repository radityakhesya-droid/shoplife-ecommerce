<?php $currentPage = $currentPage ?? 'home'; ?>
<header class="navbar" id="mainNavbar">
  <div class="container navbar-inner">
    <div style="display:flex;align-items:center;gap:10px;">
      <button class="icon-btn hamburger-btn" id="openMobileMenu" aria-label="Buka menu">
        <i data-lucide="menu" width="22" height="22"></i>
      </button>
      <a href="index.php" class="brand-logo">
        <span class="brand-mark"><i data-lucide="shopping-bag" width="18" height="18"></i></span>
        SHOP<span>LIFE</span>
      </a>
    </div>

    <div class="nav-search">
      <i data-lucide="search" width="18" height="18" class="nav-search-icon"></i>
      <input
        type="text"
        id="globalSearchInput"
        class="nav-search-input"
        placeholder="Cari kaos, sneakers, SKU (misal: HD-PRM-001)..."
        autocomplete="off"
      >
      <div class="search-dropdown" id="searchDropdown"></div>
    </div>

    <nav aria-label="Navigasi utama">
      <ul class="nav-links">
        <li><a href="index.php#kategori" class="nav-link <?= $currentPage === 'category' ? 'active' : '' ?>">Kategori</a></li>
        <li><a href="promotions.php" class="nav-link <?= $currentPage === 'promotions' ? 'active' : '' ?>">Promo</a></li>
        <li><a href="products.php?sort=newest" class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">Produk Terbaru</a></li>
        <li><a href="index.php#best-seller" class="nav-link">Best Seller</a></li>
      </ul>
    </nav>

    <div class="nav-actions">
      <a href="integration.php" class="nav-sync-pill" title="Dashboard Integrasi Inventory">
        <span class="nav-sync-dot"></span>
        <span>Inventory Sync</span>
      </a>

      <a href="wishlist.php" class="icon-btn" aria-label="Wishlist">
        <i data-lucide="heart" width="20" height="20"></i>
        <span class="icon-badge" id="wishlistCount">0</span>
      </a>

      <a href="account.php" class="icon-btn" aria-label="Akun Saya">
        <i data-lucide="user" width="20" height="20"></i>
      </a>

      <button class="icon-btn" id="openCartBtn" aria-label="Keranjang Belanja">
        <i data-lucide="shopping-cart" width="20" height="20"></i>
        <span class="icon-badge" id="cartCount">0</span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer -->
<div class="drawer-overlay" id="mobileMenuOverlay"></div>
<aside class="mobile-menu-drawer" id="mobileMenuDrawer">
  <div style="display:flex;align-items:center;justify-content:space-between;">
    <a href="index.php" class="brand-logo">
      <span class="brand-mark"><i data-lucide="shopping-bag" width="18" height="18"></i></span>
      SHOP<span>LY</span>
    </a>
    <button class="icon-btn" id="closeMobileMenu" aria-label="Tutup menu">
      <i data-lucide="x" width="20" height="20"></i>
    </button>
  </div>
  <nav style="display:flex;flex-direction:column;gap:14px;margin-top:8px;">
    <a href="index.php" class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>">Beranda</a>
    <a href="products.php" class="nav-link">Semua Produk</a>
    <a href="promotions.php" class="nav-link">Promo & Flash Sale</a>
    <a href="wishlist.php" class="nav-link">Wishlist Saya</a>
    <a href="account.php" class="nav-link">Akun & Pesanan</a>
    <a href="integration.php" class="nav-link" style="color:var(--accent);display:flex;align-items:center;gap:8px;">
      <i data-lucide="refresh-cw" width="16" height="16"></i> Integrasi Inventory
    </a>
  </nav>
</aside>