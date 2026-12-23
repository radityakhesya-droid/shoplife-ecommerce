<?php
require_once 'data/products.php';

$products = $products ?? [];
$productId = $_GET['id'] ?? null;
$product = null;

foreach ($products as $item) {
    if ((string)($item['id'] ?? '') === (string)$productId) {
        $product = $item;
        break;
    }
}

$pageTitle = $product ? ($product['name'] ?? 'Detail Produk') : 'Produk Tidak Ditemukan';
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
        <?php if (!$product): ?>
            <div class="empty-state">
                <h2>Produk tidak ditemukan</h2>
                <p>Maaf, produk yang Anda cari tidak tersedia atau telah dihapus.</p>
                <a href="products.php" class="btn btn-primary">Kembali ke Katalog</a>
            </div>
        <?php else: ?>
            <div class="product-detail-layout" data-product-id="<?= htmlspecialchars($product['id']) ?>">
                <div class="product-gallery">
                    <img 
                        id="main-product-image" 
                        src="<?= htmlspecialchars($product['image'] ?? 'assets/images/placeholder.jpg') ?>" 
                        alt="<?= htmlspecialchars($product['name'] ?? '') ?>"
                    >
                </div>

                <div class="product-info">
                    <span class="product-category-badge"><?= htmlspecialchars($product['category'] ?? 'Umum') ?></span>
                    <h1><?= htmlspecialchars($product['name'] ?? '') ?></h1>
                    
                    <div class="product-price-block">
                        <span class="current-price">Rp <?= number_format($product['price'] ?? 0, 0, ',', '.') ?></span>
                        <?php if (!empty($product['original_price'])): ?>
                            <span class="original-price">Rp <?= number_format($product['original_price'], 0, ',', '.') ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="product-description">
                        <?= nl2br(htmlspecialchars($product['description'] ?? 'Tidak ada deskripsi produk.')) ?>
                    </p>

                    <div class="product-stock">
                        Stok: <strong><?= (int)($product['stock'] ?? 10) ?> tersedia</strong>
                    </div>

                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button type="button" id="qty-minus">-</button>
                            <input type="number" id="detail-qty" value="1" min="1" max="<?= (int)($product['stock'] ?? 99) ?>">
                            <button type="button" id="qty-plus">+</button>
                        </div>

                        <button 
                            type="button" 
                            class="btn btn-primary add-to-cart-btn" 
                            data-product-id="<?= htmlspecialchars($product['id']) ?>"
                        >
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </button>

                        <button 
                            type="button" 
                            class="btn btn-outline wishlist-btn" 
                            data-wishlist-btn="<?= htmlspecialchars($product['id']) ?>"
                        >
                            <i class="far fa-heart"></i> Wishlist
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'components/cart-modal.php'; ?>
    <?php include 'components/mobile-navigation.php'; ?>
    <?php include 'components/toast.php'; ?>
    <?php include 'components/footer.php'; ?>

    <script src="assets/js/app.js"></script>
    <script src="assets/js/wishlist.js"></script>
    <script src="assets/js/products.js"></script>
    <script src="assets/js/animations.js"></script>
</body>
</html>