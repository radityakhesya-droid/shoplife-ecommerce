<?php
$currentPage = 'category';
require_once __DIR__ . '/data/categories.php';
require_once __DIR__ . '/data/products.php';
require_once __DIR__ . '/components/category-card.php';
require_once __DIR__ . '/components/product-card.php';

$selectedSlug = $_GET['cat'] ?? 'all';
$selectedSort = $_GET['sort'] ?? 'popular';

$activeCategory = $categories[0];
foreach ($categories as $c) {
    if ($c['id'] === $selectedSlug) {
        $activeCategory = $c;
        break;
    }
}

$filtered = $selectedSlug === 'all'
    ? $products
    : array_values(array_filter($products, fn($p) => $p['category_id'] === $selectedSlug));

usort($filtered, function ($a, $b) use ($selectedSort) {
    return match ($selectedSort) {
        'price_asc'  => $a['price'] <=> $b['price'],
        'price_desc' => $b['price'] <=> $a['price'],
        'rating'     => $b['rating'] <=> $a['rating'],
        'newest'     => ($b['is_new'] ? 1 : 0) <=> ($a['is_new'] ? 1 : 0),
        default      => $b['sold'] <=> $a['sold'],
    };
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($activeCategory['name']) ?> — SHOPLIFE</title>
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
        <span>Kategori</span>
        <i data-lucide="chevron-right" width="14" height="14"></i>
        <strong style="color:var(--secondary);"><?= htmlspecialchars($activeCategory['name']) ?></strong>
      </nav>
      <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;">
        <div>
          <h1 class="page-title"><?= htmlspecialchars($activeCategory['name']) ?></h1>
          <p class="section-subtitle">Menampilkan <?= count($filtered) ?> produk pilihan dengan stok tersinkronisasi.</p>
        </div>

        <form method="GET" style="display:flex;align-items:center;gap:10px;">
          <input type="hidden" name="cat" value="<?= htmlspecialchars($selectedSlug) ?>">
          <label for="sortSelect" style="font-size:0.84rem;color:var(--text-secondary);font-weight:600;">Urutkan:</label>
          <select id="sortSelect" name="sort" class="form-control" style="width:auto;background:var(--white);" onchange="this.form.submit()">
            <option value="popular" <?= $selectedSort === 'popular' ? 'selected' : '' ?>>Terpopuler</option>
            <option value="newest" <?= $selectedSort === 'newest' ? 'selected' : '' ?>>Produk Terbaru</option>
            <option value="price_asc" <?= $selectedSort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
            <option value="price_desc" <?= $selectedSort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
            <option value="rating" <?= $selectedSort === 'rating' ? 'selected' : '' ?>>Rating Tertinggi</option>
          </select>
        </form>
      </div>
    </div>
  </section>

  <main class="section">
    <div class="container">
      <div class="category-grid" style="margin-bottom:32px;">
        <?php foreach ($categories as $cat): ?>
          <a href="category.php?cat=<?= urlencode($cat['id']) ?>" class="category-card <?= $cat['id'] === $selectedSlug ? 'active' : '' ?>">
            <span class="category-icon"><i data-lucide="<?= htmlspecialchars($cat['icon']) ?>" width="22" height="22"></i></span>
            <span class="category-name"><?= htmlspecialchars($cat['name']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($filtered)): ?>
        <div class="surface-card" style="text-align:center;padding:56px 24px;">
          <i data-lucide="package-search" width="46" height="46" style="margin:0 auto 12px;color:var(--text-secondary);"></i>
          <h3>Belum ada produk di kategori ini</h3>
          <p class="section-subtitle" style="margin-bottom:20px;">Coba pilih kategori lain untuk melihat koleksi terbaru kami.</p>
          <a href="category.php?cat=all" class="btn btn-primary">Lihat Semua Produk</a>
        </div>
      <?php else: ?>
        <div class="product-grid">
          <?php foreach ($filtered as $item): ?>
            <?php renderProductCard($item); ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>
  <?php include __DIR__ . '/components/cart-modal.php'; ?>
  <?php include __DIR__ . '/components/toast.php'; ?>
  <?php include __DIR__ . '/components/mobile-navigation.php'; ?>

  <script>window.SHOPLIFE_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/animations.js"></script>
</body>
</html>