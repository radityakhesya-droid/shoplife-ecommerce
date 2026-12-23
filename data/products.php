<?php
if (!function_exists('formatRupiah')) {
    function formatRupiah($amount) {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}

$fallbackProducts = [
    [
        'id' => 1,
        'sku' => 'TS-OVR-022',
        'name' => 'Oversized Premium T-Shirt',
        'category' => 'Fashion Pria',
        'category_id' => 'fashion-pria',
        'brand' => 'ShopLife Studio',
        'price' => 129000,
        'original_price' => 199000,
        'discount' => 35,
        'rating' => 4.9,
        'reviews' => 214,
        'sold' => 480,
        'stock' => 12,
        'initial_stock' => 60,
        'inventory_stock' => 12,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => true,
        'is_best_seller' => true,
        'is_new' => true,
        'colors' => ['#303841', '#EFE8DD', '#FFFFFF'],
        'sizes' => ['S', 'M', 'L', 'XL'],
        'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=80',
        'description' => 'Kaos potongan oversized berbahan Cotton Combed 24s heavyweight yang sejuk, jatuh rapi, dan nyaman dipakai sepanjang hari.'
    ],
    [
        'id' => 2,
        'sku' => 'SN-CLS-008',
        'name' => 'Classic Sneakers Low',
        'category' => 'Sneakers',
        'category_id' => 'sneakers',
        'brand' => 'UrbanStep',
        'price' => 449000,
        'original_price' => 699000,
        'discount' => 36,
        'rating' => 4.8,
        'reviews' => 168,
        'sold' => 390,
        'stock' => 8,
        'initial_stock' => 40,
        'inventory_stock' => 8,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => true,
        'is_best_seller' => true,
        'is_new' => false,
        'colors' => ['#FFFFFF', '#EFE8DD', '#303841'],
        'sizes' => ['39', '40', '41', '42', '43'],
        'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=700&q=80',
        'description' => 'Sneakers minimalis dengan insole memory foam empuk dan outsole karet anti-slip untuk gaya kasual harian.'
    ],
    [
        'id' => 3,
        'sku' => 'AK-TSK-019',
        'name' => 'Minimalist Backpack',
        'category' => 'Tas',
        'category_id' => 'tas',
        'brand' => 'NordPack',
        'price' => 329000,
        'original_price' => 489000,
        'discount' => 33,
        'rating' => 4.9,
        'reviews' => 132,
        'sold' => 315,
        'stock' => 15,
        'initial_stock' => 50,
        'inventory_stock' => 10,
        'sync_status' => 'Perlu Sinkronisasi',
        'is_flash_sale' => true,
        'is_best_seller' => true,
        'is_new' => true,
        'colors' => ['#303841', '#76ABAE', '#EFE8DD'],
        'sizes' => ['15 Inch'],
        'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80',
        'description' => 'Ransel water-repellent dengan kompartemen laptop 15 inci berlapis busa lembut dan desain ergonomis.'
    ],
    [
        'id' => 4,
        'sku' => 'HD-PRM-001',
        'name' => 'Casual Heavyweight Hoodie',
        'category' => 'Fashion Pria',
        'category_id' => 'fashion-pria',
        'brand' => 'ShopLife Studio',
        'price' => 279000,
        'original_price' => 429000,
        'discount' => 35,
        'rating' => 4.8,
        'reviews' => 189,
        'sold' => 520,
        'stock' => 120,
        'initial_stock' => 150,
        'inventory_stock' => 115,
        'sync_status' => 'Perlu Sinkronisasi',
        'is_flash_sale' => true,
        'is_best_seller' => true,
        'is_new' => false,
        'colors' => ['#303841', '#EFE8DD', '#7A8490'],
        'sizes' => ['M', 'L', 'XL'],
        'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=80',
        'description' => 'Hoodie fleece katun 330gsm dengan potongan boxy modern, lembut di bagian dalam dan kokoh di bagian luar.'
    ],
    [
        'id' => 5,
        'sku' => 'TOT-005',
        'name' => 'Canvas Tote Bag Daily',
        'category' => 'Tas',
        'category_id' => 'tas',
        'brand' => 'NordPack',
        'price' => 149000,
        'original_price' => 210000,
        'discount' => 29,
        'rating' => 4.7,
        'reviews' => 94,
        'sold' => 270,
        'stock' => 34,
        'initial_stock' => 80,
        'inventory_stock' => 34,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => true,
        'is_new' => true,
        'colors' => ['#EFE8DD', '#303841'],
        'sizes' => ['All Size'],
        'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80',
        'description' => 'Tote bag kanvas tebal dengan resleting utama, kantong botol minum, dan saku dalam untuk barang penting.'
    ],
    [
        'id' => 6,
        'sku' => 'AK-TPB-011',
        'name' => 'Premium Cotton Cap',
        'category' => 'Accessories',
        'category_id' => 'accessories',
        'brand' => 'ShopLife Studio',
        'price' => 89000,
        'original_price' => 149000,
        'discount' => 40,
        'rating' => 4.8,
        'reviews' => 76,
        'sold' => 235,
        'stock' => 42,
        'initial_stock' => 90,
        'inventory_stock' => 42,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => true,
        'is_best_seller' => true,
        'is_new' => false,
        'colors' => ['#303841', '#EFE8DD', '#76ABAE'],
        'sizes' => ['Adjustable'],
        'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=700&q=80',
        'description' => 'Topi baseball berbahan cotton twill brushed dengan buckle logam matte dan bordir minimalis.'
    ],
    [
        'id' => 7,
        'sku' => 'WLT-007',
        'name' => 'Slim Leather Wallet',
        'category' => 'Accessories',
        'category_id' => 'accessories',
        'brand' => 'Kraftr',
        'price' => 179000,
        'original_price' => 249000,
        'discount' => 28,
        'rating' => 4.9,
        'reviews' => 112,
        'sold' => 310,
        'stock' => 27,
        'initial_stock' => 60,
        'inventory_stock' => 27,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => true,
        'is_new' => false,
        'colors' => ['#303841', '#7A543E'],
        'sizes' => ['Compact'],
        'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=700&q=80',
        'description' => 'Dompet ramping dengan proteksi RFID, 6 slot kartu, dan material kulit vegan bertekstur halus.'
    ],
    [
        'id' => 8,
        'sku' => 'JK-CSL-014',
        'name' => 'Essential Coach Jacket',
        'category' => 'Fashion Pria',
        'category_id' => 'fashion-pria',
        'brand' => 'ShopLife Studio',
        'price' => 359000,
        'original_price' => 499000,
        'discount' => 28,
        'rating' => 4.9,
        'reviews' => 145,
        'sold' => 295,
        'stock' => 19,
        'initial_stock' => 45,
        'inventory_stock' => 19,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => true,
        'is_new' => true,
        'colors' => ['#303841', '#76ABAE'],
        'sizes' => ['M', 'L', 'XL'],
        'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&q=80',
        'description' => 'Jaket windbreaker ringan dengan lapisan furing adem, kancing snap matte, dan siluet modern.'
    ],
    [
        'id' => 9,
        'sku' => 'WMN-009',
        'name' => 'Linen Relaxed Blazer',
        'category' => 'Fashion Wanita',
        'category_id' => 'fashion-wanita',
        'brand' => 'Atelier Aura',
        'price' => 389000,
        'original_price' => 549000,
        'discount' => 29,
        'rating' => 4.9,
        'reviews' => 88,
        'sold' => 190,
        'stock' => 22,
        'initial_stock' => 50,
        'inventory_stock' => 22,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => false,
        'is_new' => true,
        'colors' => ['#EFE8DD', '#FFFFFF', '#303841'],
        'sizes' => ['S', 'M', 'L'],
        'image' => 'https://images.unsplash.com/photo-1591369822096-ffd140ec948f?auto=format&fit=crop&w=700&q=80',
        'description' => 'Blazer linen premium berpotongan santai untuk tampilan smart-casual dari kantor hingga hangout.'
    ],
    [
        'id' => 10,
        'sku' => 'WMN-010',
        'name' => 'Knit Ribbed Cardigan',
        'category' => 'Fashion Wanita',
        'category_id' => 'fashion-wanita',
        'brand' => 'Atelier Aura',
        'price' => 229000,
        'original_price' => 319000,
        'discount' => 28,
        'rating' => 4.8,
        'reviews' => 104,
        'sold' => 210,
        'stock' => 31,
        'initial_stock' => 70,
        'inventory_stock' => 31,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => false,
        'is_new' => true,
        'colors' => ['#EFE8DD', '#76ABAE'],
        'sizes' => ['All Size'],
        'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=700&q=80',
        'description' => 'Cardigan rajut lembut tidak gatal dengan tekstur rib halus dan kancing bernuansa natural.'
    ],
    [
        'id' => 11,
        'sku' => 'HOM-011',
        'name' => 'Ceramic Reed Diffuser Set',
        'category' => 'Home & Lifestyle',
        'category_id' => 'home-lifestyle',
        'brand' => 'Sora Living',
        'price' => 165000,
        'original_price' => 240000,
        'discount' => 31,
        'rating' => 4.9,
        'reviews' => 63,
        'sold' => 145,
        'stock' => 18,
        'initial_stock' => 40,
        'inventory_stock' => 18,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => false,
        'is_new' => true,
        'colors' => ['#EFE8DD', '#FFFFFF'],
        'sizes' => ['150ml'],
        'image' => 'https://images.unsplash.com/photo-1602928321679-560bb453f190?auto=format&fit=crop&w=700&q=80',
        'description' => 'Pengharum ruangan aroma white tea & cedarwood dalam wadah keramik matte minimalis.'
    ],
    [
        'id' => 12,
        'sku' => 'BTY-012',
        'name' => 'Hydra Glow Serum 30ml',
        'category' => 'Beauty',
        'category_id' => 'beauty',
        'brand' => 'Lume Skin',
        'price' => 139000,
        'original_price' => 199000,
        'discount' => 30,
        'rating' => 4.8,
        'reviews' => 121,
        'sold' => 260,
        'stock' => 45,
        'initial_stock' => 100,
        'inventory_stock' => 45,
        'sync_status' => 'Sinkron',
        'is_flash_sale' => false,
        'is_best_seller' => false,
        'is_new' => true,
        'colors' => ['#FFFFFF'],
        'sizes' => ['30ml'],
        'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=700&q=80',
        'description' => 'Serum hidrasi harian dengan Niacinamide & Hyaluronic Acid untuk kulit terasa kenyal dan cerah.'
    ]
];

$productsSource = 'fallback';
$products = $fallbackProducts;

$ecSupabaseConfig = __DIR__ . '/../config/supabase.php';
if (is_file($ecSupabaseConfig)) {
    require_once $ecSupabaseConfig;
}

if (function_exists('ec_supabase')) {
    $res = ec_supabase('GET', 'products?select=*&order=id.asc');
    if (!empty($res['ok']) && is_array($res['data']) && count($res['data']) > 0) {
        $categoryLabels = [
            'fashion-pria'   => 'Fashion Pria',
            'fashion-wanita' => 'Fashion Wanita',
            'sneakers'       => 'Sneakers',
            'tas'            => 'Tas',
            'accessories'    => 'Accessories',
            'home-lifestyle' => 'Home & Lifestyle',
            'beauty'         => 'Beauty',
        ];

        $toList = static function ($value, array $default): array {
            if (is_array($value)) {
                return array_values($value);
            }
            if (!is_string($value) || trim($value) === '') {
                return $default;
            }
            $trimmed = trim($value);
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return array_values($decoded);
            }
            if (str_starts_with($trimmed, '{') && str_ends_with($trimmed, '}')) {
                $inner = trim(substr($trimmed, 1, -1));
                if ($inner === '') {
                    return [];
                }
                return array_map(
                    static fn($s) => trim($s, " \t\n\r\0\x0B\""),
                    explode(',', $inner)
                );
            }
            return array_values(array_filter(
                array_map('trim', explode(',', $trimmed)),
                static fn($s) => $s !== ''
            ));
        };

        $fallbackById = [];
        $fallbackBySku = [];
        foreach ($fallbackProducts as $fp) {
            $fallbackById[(int) $fp['id']] = $fp;
            $fallbackBySku[(string) $fp['sku']] = $fp;
        }

        $merged = [];
        foreach ($res['data'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = isset($row['id']) ? (int) $row['id'] : 0;
            $sku = (string) ($row['sku'] ?? '');
            $base = $fallbackById[$id] ?? ($fallbackBySku[$sku] ?? [
                'id'              => $id,
                'sku'             => $sku,
                'name'            => $sku,
                'category'        => 'Lainnya',
                'category_id'     => 'lainnya',
                'brand'           => 'ShopLife Studio',
                'price'           => 0,
                'original_price'  => 0,
                'discount'        => 0,
                'rating'          => 0.0,
                'reviews'         => 0,
                'sold'            => 0,
                'stock'           => 0,
                'initial_stock'   => 0,
                'inventory_stock' => 0,
                'sync_status'     => 'Sinkron',
                'is_flash_sale'   => false,
                'is_best_seller'  => false,
                'is_new'          => false,
                'colors'          => ['#303841'],
                'sizes'           => ['All Size'],
                'image'           => '',
                'description'     => '',
            ]);

            $catId = (array_key_exists('category_id', $row) && $row['category_id'] !== null && $row['category_id'] !== '')
                ? (string) $row['category_id']
                : (string) $base['category_id'];

            $category = (array_key_exists('category', $row) && $row['category'] !== null && $row['category'] !== '')
                ? (string) $row['category']
                : ((string) ($base['category'] ?? '') !== ''
                    ? (string) $base['category']
                    : ($categoryLabels[$catId] ?? ucwords(str_replace('-', ' ', $catId))));

            $stockVal = (array_key_exists('stock', $row) && $row['stock'] !== null)
                ? (int) round((float) $row['stock'])
                : (int) $base['stock'];

            $invStockVal = (array_key_exists('inventory_stock', $row) && $row['inventory_stock'] !== null)
                ? (int) round((float) $row['inventory_stock'])
                : $stockVal;

            $imgRow = $row['image'] ?? ($row['image_url'] ?? null);

            $merged[] = [
                'id'              => $id > 0 ? $id : (int) $base['id'],
                'sku'             => $sku !== '' ? $sku : (string) $base['sku'],
                'name'            => (array_key_exists('name', $row) && $row['name'] !== null && $row['name'] !== '') ? (string) $row['name'] : (string) $base['name'],
                'category'        => $category,
                'category_id'     => $catId,
                'brand'           => (array_key_exists('brand', $row) && $row['brand'] !== null && $row['brand'] !== '') ? (string) $row['brand'] : (string) $base['brand'],
                'price'           => (array_key_exists('price', $row) && $row['price'] !== null) ? (int) round((float) $row['price']) : (int) $base['price'],
                'original_price'  => (array_key_exists('original_price', $row) && $row['original_price'] !== null) ? (int) round((float) $row['original_price']) : (int) $base['original_price'],
                'discount'        => (array_key_exists('discount', $row) && $row['discount'] !== null) ? (int) round((float) $row['discount']) : (int) $base['discount'],
                'rating'          => (array_key_exists('rating', $row) && $row['rating'] !== null) ? (float) $row['rating'] : (float) $base['rating'],
                'reviews'         => (array_key_exists('reviews', $row) && $row['reviews'] !== null) ? (int) $row['reviews'] : (int) $base['reviews'],
                'sold'            => (array_key_exists('sold', $row) && $row['sold'] !== null) ? (int) $row['sold'] : (int) $base['sold'],
                'stock'           => $stockVal,
                'initial_stock'   => (array_key_exists('initial_stock', $row) && $row['initial_stock'] !== null) ? (int) $row['initial_stock'] : (int) $base['initial_stock'],
                'inventory_stock' => $invStockVal,
                'sync_status'     => (array_key_exists('sync_status', $row) && $row['sync_status'] !== null && $row['sync_status'] !== '') ? (string) $row['sync_status'] : (string) $base['sync_status'],
                'is_flash_sale'   => (array_key_exists('is_flash_sale', $row) && $row['is_flash_sale'] !== null) ? filter_var($row['is_flash_sale'], FILTER_VALIDATE_BOOLEAN) : (bool) $base['is_flash_sale'],
                'is_best_seller'  => (array_key_exists('is_best_seller', $row) && $row['is_best_seller'] !== null) ? filter_var($row['is_best_seller'], FILTER_VALIDATE_BOOLEAN) : (bool) $base['is_best_seller'],
                'is_new'          => (array_key_exists('is_new', $row) && $row['is_new'] !== null) ? filter_var($row['is_new'], FILTER_VALIDATE_BOOLEAN) : (bool) $base['is_new'],
                'colors'          => array_key_exists('colors', $row) ? $toList($row['colors'], (array) $base['colors']) : (array) $base['colors'],
                'sizes'           => array_key_exists('sizes', $row) ? $toList($row['sizes'], (array) $base['sizes']) : (array) $base['sizes'],
                'image'           => ($imgRow !== null && $imgRow !== '') ? (string) $imgRow : (string) $base['image'],
                'description'     => (array_key_exists('description', $row) && $row['description'] !== null && $row['description'] !== '') ? (string) $row['description'] : (string) $base['description'],
            ];
        }

        if (count($merged) > 0) {
            $products = $merged;
            $productsSource = 'supabase';
        }
    }
}