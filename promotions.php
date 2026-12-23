<?php
$pageTitle = "Promo & Penawaran Spesial";
require_once 'data/products.php';
require_once 'data/promotions.php';
require_once __DIR__ . '/components/product-card.php';

$products = $products ?? [];
$promotions = $promotions ?? [];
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
            <h1>Promo & Penawaran Spesial</h1>
            <p>Gunakan kode voucher berikut saat checkout untuk mendapatkan potongan harga.</p>
        </div>

        <?php include 'components/flash-sale.php'; ?>

        <div class="promotions-grid">
            <?php if (empty($promotions)): ?>
                <div class="empty-state">
                    <p>Belum ada promo aktif saat ini. Nantikan penawaran menarik berikutnya!</p>
                </div>
            <?php else: ?>
                <?php foreach ($promotions as $promo): ?>
                    <div class="promo-card">
                        <div class="promo-card-header">
                            <span class="promo-badge"><?= htmlspecialchars($promo['discount'] ?? 'PROMO') ?></span>
                            <?php if (!empty($promo['valid_until'])): ?>
                                <small>Berlaku hingga <?= htmlspecialchars($promo['valid_until']) ?></small>
                            <?php endif; ?>
                        </div>
                        <h3><?= htmlspecialchars($promo['title'] ?? 'Penawaran Spesial') ?></h3>
                        <p><?= htmlspecialchars($promo['description'] ?? '') ?></p>
                        <?php if (!empty($promo['code'])): ?>
                            <div class="promo-code-box">
                                <code><?= htmlspecialchars($promo['code']) ?></code>
                                <button type="button" class="btn btn-sm btn-outline" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($promo['code']) ?>'); alert('Kode disalin!');">
                                    Salin Kode
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'components/cart-modal.php'; ?>
    <?php include 'components/mobile-navigation.php'; ?>
    <?php include 'components/toast.php'; ?>
    <?php include 'components/footer.php'; ?>

    <script src="assets/js/app.js"></script>
    <script src="assets/js/wishlist.js"></script>
    <script src="assets/js/animations.js"></script>
</body>
</html>