<?php
$pageTitle = "Semua Produk";
require_once 'data/products.php';
require_once 'data/categories.php';
require_once 'components/product-card.php';

$products = $products ?? [];
$categories = $categories ?? [];
$activeCategory = $_GET['category'] ?? 'all';
$searchQuery = trim($_GET['q'] ?? '');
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
            <h1>Katalog Produk</h1>
            <p id="products-count">Menampilkan <?= count($products) ?> produk</p>
        </div>

        <div class="filter-bar">
            <input 
                type="text" 
                id="product-search" 
                placeholder="Cari produk..." 
                value="<?= htmlspecialchars($searchQuery) ?>"
            >

            <select id="filter-category">
                <option value="all">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <?php $slug = $cat['slug'] ?? strtolower($cat['name'] ?? ''); ?>
                    <option value="<?= htmlspecialchars($slug) ?>" <?= $activeCategory === $slug ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'] ?? $slug) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="sort-products">
                <option value="default">Urutan Default</option>
                <option value="price-asc">Harga: Rendah ke Tinggi</option>
                <option value="price-desc">Harga: Tinggi ke Rendah</option>
                <option value="name-asc">Nama: A - Z</option>
            </select>
        </div>

        <div id="products-grid" class="products-grid">
            <?php foreach ($products as $product): ?>
                <div 
                    data-product-card
                    data-product-id="<?= htmlspecialchars($product['id'] ?? '') ?>"
                    data-name="<?= htmlspecialchars($product['name'] ?? '') ?>"
                    data-category="<?= htmlspecialchars(strtolower($product['category'] ?? '')) ?>"
                    data-price="<?= htmlspecialchars($product['price'] ?? 0) ?>"
                >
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
    <script src="assets/js/products.js"></script>
    <script src="assets/js/animations.js"></script>
</body>
</html>