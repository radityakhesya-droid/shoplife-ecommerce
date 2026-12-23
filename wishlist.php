<?php
$pageTitle = "Wishlist Saya";
require_once 'data/products.php';
require_once 'components/product-card.php';

$products = $products ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - SHOPLIFE</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <?php include 'components/announcement-bar.php'; ?>
    <?php include 'components/navbar.php'; ?>

    <main class="container section-padding">
        <div class="page-header">
            <h1>Wishlist Saya</h1>
            <p id="wishlist-subtitle">Daftar produk yang Anda simpan untuk dibeli nanti.</p>
        </div>

        <div id="wishlist-empty" class="empty-state" style="display: none;">
            <h3>Wishlist Anda masih kosong</h3>
            <p>Jelajahi katalog kami dan simpan produk favorit Anda di sini.</p>
            <a href="products.php" class="btn btn-primary">Mulai Belanja</a>
        </div>

        <div id="wishlist-grid" class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="wishlist-item-wrapper" data-product-id="<?= htmlspecialchars($product['id'] ?? '') ?>" style="display: none;">
                    <?php
                    if (function_exists('renderProductCard')) {
                        echo renderProductCard($product);
                    }
                    ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include 'components/cart-modal.php'; ?>
    <?php include 'components/mobile-navigation.php'; ?>
    <?php include 'components/toast.php'; ?>
    <?php include 'components/footer.php'; ?>

    <script src="assets/js/app.js"></script>
    <script src="assets/js/wishlist.js"></script>
    <script src="assets/js/animations.js"></script>
    <script>
        function renderWishlistPage() {
            const savedIds = Wishlist.getIds();
            const wrappers = document.querySelectorAll('.wishlist-item-wrapper');
            const emptyState = document.getElementById('wishlist-empty');
            const subtitle = document.getElementById('wishlist-subtitle');
            let visibleCount = 0;

            wrappers.forEach(el => {
                const pid = String(el.dataset.productId || '');
                if (savedIds.includes(pid)) {
                    el.style.display = '';
                    visibleCount++;
                } else {
                    el.style.display = 'none';
                }
            });

            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
            if (subtitle) {
                subtitle.textContent = visibleCount > 0
                    ? `Menampilkan ${visibleCount} produk tersimpan.`
                    : 'Daftar produk yang Anda simpan untuk dibeli nanti.';
            }
        }

        document.addEventListener('DOMContentLoaded', renderWishlistPage);
        window.addEventListener('wishlist:updated', renderWishlistPage);
    </script>
</body>
</html>