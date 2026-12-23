<?php $currentPage = $currentPage ?? 'home'; ?>
<nav class="mobile-bottom-nav" aria-label="Navigasi mobile">
  <div class="mobile-bottom-nav-list">
    <a href="index.php" class="mobile-nav-item <?= $currentPage === 'home' ? 'active' : '' ?>">
      <i data-lucide="home" width="20" height="20"></i>
      <span>Beranda</span>
    </a>
    <a href="products.php" class="mobile-nav-item <?= $currentPage === 'products' ? 'active' : '' ?>">
      <i data-lucide="layout-grid" width="20" height="20"></i>
      <span>Kategori</span>
    </a>
    <a href="wishlist.php" class="mobile-nav-item <?= $currentPage === 'wishlist' ? 'active' : '' ?>">
      <i data-lucide="heart" width="20" height="20"></i>
      <span>Wishlist</span>
    </a>
    <a href="orders.php" class="mobile-nav-item <?= $currentPage === 'orders' ? 'active' : '' ?>">
      <i data-lucide="package" width="20" height="20"></i>
      <span>Pesanan</span>
    </a>
    <a href="account.php" class="mobile-nav-item <?= $currentPage === 'account' ? 'active' : '' ?>">
      <i data-lucide="user" width="20" height="20"></i>
      <span>Akun</span>
    </a>
  </div>
</nav>