<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/auth.php';
if (!is_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Akses khusus admin. Silakan login sebagai admin.']);
    exit;
}

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0775, true);
}

$settingsPath = $storageDir . '/integration_settings.json';
$logsPath = $storageDir . '/integration_logs.json';

function mask_secret(string $value): string
{
    $len = strlen($value);
    if ($len === 0) {
        return 'Belum dikonfigurasi';
    }
    if ($len <= 8) {
        return str_repeat('•', $len);
    }
    return substr($value, 0, 6) . '••••••••••••' . substr($value, -4);
}

function read_json_file(string $path, array $default): array
{
    if (!is_file($path)) {
        return $default;
    }
    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
        return $default;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $default;
}

function write_json_file(string $path, array $data): void
{
    file_put_contents(
        $path,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        LOCK_EX
    );
}

function load_settings(string $path): array
{
    $defaults = [
        'store_id'      => 'STR-SHOPLIFE-ID01',
        'frequency'     => '15m',
        'sync_products' => true,
        'sync_stock'    => true,
        'sync_orders'   => true,
        'sync_price'    => false,
        'last_sync'     => null,
    ];
    $saved = read_json_file($path, []);
    return array_merge($defaults, $saved);
}

function format_wib(?string $raw): string
{
    if ($raw === null || trim($raw) === '') {
        return 'Belum pernah';
    }
    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    try {
        $dt = (new DateTimeImmutable($raw))->setTimezone(new DateTimeZone('Asia/Jakarta'));
        return $dt->format('d') . ' ' . $months[(int) $dt->format('n')] . ' ' . $dt->format('Y, H:i') . ' WIB';
    } catch (Throwable $e) {
        return $raw;
    }
}

function format_wib_date(?string $raw): string
{
    if ($raw === null || trim($raw) === '') {
        return '-';
    }
    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    try {
        $dt = (new DateTimeImmutable($raw))->setTimezone(new DateTimeZone('Asia/Jakarta'));
        return $dt->format('d') . ' ' . $months[(int) $dt->format('n')] . ' ' . $dt->format('Y');
    } catch (Throwable $e) {
        return $raw;
    }
}

function now_wib_iso(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('c');
}

function append_log(string $logsPath, string $activity, string $detail, string $status = 'Berhasil'): void
{
    $logs = read_json_file($logsPath, []);
    $time = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('H:i:s');
    array_unshift($logs, [
        'time'     => $time,
        'at'       => now_wib_iso(),
        'activity' => $activity,
        'detail'   => $detail,
        'status'   => $status,
    ]);
    if (count($logs) > 50) {
        $logs = array_slice($logs, 0, 50);
    }
    write_json_file($logsPath, $logs);
}

function extract_list_data(array $apiRes): array
{
    if (empty($apiRes['ok']) || !is_array($apiRes['data'])) {
        return [];
    }
    $payload = $apiRes['data'];
    if (isset($payload['data']) && is_array($payload['data'])) {
        if (isset($payload['data']['sku'])) {
            return [$payload['data']];
        }
        return array_values($payload['data']);
    }
    return array_is_list($payload) ? $payload : [];
}

function build_overview(string $settingsPath, string $logsPath): array
{
    $settings = load_settings($settingsPath);
    $healthRes = warehouse_api('health');
    $whProdRes = warehouse_api('products');
    $ecProdRes = ec_supabase('GET', 'products?select=*&order=id.asc');
    $ordersRes = ec_supabase('GET', 'orders?select=*&order=order_date.desc.nullslast,created_at.desc');
    $itemsRes  = ec_supabase('GET', 'order_items?select=*&order=id.asc');

    $warehouseMap = [];
    $whKnown = !empty($whProdRes['ok']);
    if ($whKnown) {
        foreach (extract_list_data($whProdRes) as $wp) {
            if (is_array($wp) && isset($wp['sku']) && trim((string) $wp['sku']) !== '') {
                $warehouseMap[trim((string) $wp['sku'])] = $wp;
            }
        }
    }

    $categoryLabels = [
        'fashion-pria'   => 'Fashion Pria',
        'fashion-wanita' => 'Fashion Wanita',
        'sneakers'       => 'Sneakers',
        'tas'            => 'Tas',
        'accessories'    => 'Accessories',
        'home-lifestyle' => 'Home & Lifestyle',
        'beauty'         => 'Beauty',
    ];

    $products = [];
    $ecSkus = [];
    $mappedCount = 0;
    $syncedCount = 0;
    $mismatchCount = 0;
    $storefrontOnlyCount = 0;

    if (!empty($ecProdRes['ok']) && is_array($ecProdRes['data'])) {
        foreach ($ecProdRes['data'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $sku = trim((string) ($row['sku'] ?? ''));
            if ($sku !== '') {
                $ecSkus[$sku] = true;
            }
            $catId = (string) ($row['category_id'] ?? '');
            $category = (string) ($row['category'] ?? ($categoryLabels[$catId] ?? ucwords(str_replace('-', ' ', $catId))));
            $stock = array_key_exists('stock', $row) && $row['stock'] !== null ? (int) round((float) $row['stock']) : 0;
            $dbInvStock = array_key_exists('inventory_stock', $row) && $row['inventory_stock'] !== null ? (int) round((float) $row['inventory_stock']) : $stock;

            if ($whKnown) {
                $inWarehouse = isset($warehouseMap[$sku]);
                if ($inWarehouse) {
                    $whRow = $warehouseMap[$sku];
                    $invStock = array_key_exists('stock', $whRow) && $whRow['stock'] !== null ? (int) round((float) $whRow['stock']) : $dbInvStock;
                    $mappedCount++;
                    if ($stock === $invStock) {
                        $syncedCount++;
                        $syncStatus = 'Sinkron';
                    } else {
                        $mismatchCount++;
                        $syncStatus = 'Perlu Sinkronisasi';
                    }
                } else {
                    $invStock = null;
                    $storefrontOnlyCount++;
                    $syncStatus = 'Hanya Storefront';
                }
            } else {
                $inWarehouse = null;
                $invStock = $dbInvStock;
                if ($stock === $invStock) {
                    $syncedCount++;
                    $syncStatus = 'Sinkron';
                } else {
                    $mismatchCount++;
                    $syncStatus = 'Perlu Sinkronisasi';
                }
                $mappedCount++;
            }

            $products[] = [
                'id'              => (int) ($row['id'] ?? 0),
                'sku'             => $sku,
                'name'            => (string) ($row['name'] ?? $sku),
                'category'        => $category,
                'price'           => (int) round((float) ($row['price'] ?? 0)),
                'stock'           => $stock,
                'inventory_stock' => $invStock,
                'db_inventory_stock' => $dbInvStock,
                'in_warehouse'    => $inWarehouse,
                'sync_status'     => $syncStatus,
                'image'           => (string) ($row['image'] ?? $row['image_url'] ?? ''),
                'last_sync'       => $settings['last_sync'] ? format_wib((string) $settings['last_sync']) : '—',
            ];
        }
    }

    $warehouseOnlySkus = [];
    if ($whKnown) {
        foreach (array_keys($warehouseMap) as $whSku) {
            if (!isset($ecSkus[$whSku])) {
                $warehouseOnlySkus[] = $whSku;
            }
        }
    }

    $itemsByOrderId = [];
    if (!empty($itemsRes['ok']) && is_array($itemsRes['data'])) {
        foreach ($itemsRes['data'] as $it) {
            if (!is_array($it)) {
                continue;
            }
            $oid = (string) ($it['order_id'] ?? '');
            if ($oid !== '') {
                $itemsByOrderId[$oid][] = $it;
            }
        }
    }

    $orders = [];
    if (!empty($ordersRes['ok']) && is_array($ordersRes['data'])) {
        foreach ($ordersRes['data'] as $o) {
            if (!is_array($o)) {
                continue;
            }
            $oid = (string) ($o['id'] ?? '');
            $orderItems = $itemsByOrderId[$oid] ?? [];
            $skus = [];
            $qty = 0;
            foreach ($orderItems as $it) {
                if (!empty($it['sku'])) {
                    $skus[] = (string) $it['sku'];
                }
                $q = (int) ($it['quantity'] ?? $it['qty'] ?? 1);
                $qty += ($q > 0 ? $q : 1);
            }
            $orders[] = [
                'id'          => (string) ($o['order_code'] ?? $o['code'] ?? $oid),
                'date'        => format_wib_date((string) ($o['order_date'] ?? $o['created_at'] ?? '')),
                'customer'    => (string) ($o['customer_name'] ?? 'Pelanggan'),
                'sku'         => count($skus) > 0 ? implode(', ', $skus) : '-',
                'qty'         => $qty,
                'total'       => (int) round((float) ($o['total_amount'] ?? $o['subtotal'] ?? 0)),
                'order_status' => (string) ($o['status'] ?? 'Menunggu Pembayaran'),
                'sync_status' => (string) ($o['sync_status'] ?? 'Pesanan Baru'),
            ];
        }
    }

    $logs = read_json_file($logsPath, []);
    $lastSyncLabel = $settings['last_sync'] ? format_wib((string) $settings['last_sync']) : 'Belum pernah';
    $freqLabels = [
        'realtime' => 'Manual / Realtime saat tombol diklik',
        '15m'      => 'Jadwal preferensi: setiap 15 menit',
        '1h'       => 'Jadwal preferensi: setiap 1 jam',
        'manual'   => 'Manual saja',
    ];

    return [
        'connected'            => !empty($healthRes['ok']),
        'warehouse_reachable'  => $whKnown,
        'warehouse_error'      => $healthRes['error'] ?? ($whProdRes['error'] ?? null),
        'warehouse_health'     => $healthRes['data'] ?? null,
        'ecommerce_ok'         => !empty($ecProdRes['ok']),
        'ecommerce_error'      => $ecProdRes['error'] ?? null,
        'products'             => $products,
        'orders'               => $orders,
        'logs'                 => $logs,
        'stats'                => [
            'total_sku'            => count($products),
            'mapped_count'         => $mappedCount,
            'synced_count'         => $syncedCount,
            'mismatch_count'       => $mismatchCount,
            'storefront_only_count' => $storefrontOnlyCount,
            'warehouse_only_skus'  => $warehouseOnlySkus,
            'sync_rate'            => $mappedCount > 0 ? (int) round(($syncedCount / $mappedCount) * 100) : 0,
        ],
        'settings'             => [
            'system_name'    => 'InventaPro Warehouse OS',
            'api_url'        => ec_env('WAREHOUSE_API_URL'),
            'api_key_masked' => mask_secret(ec_env('INTEGRATION_API_TOKEN')),
            'store_id'       => (string) $settings['store_id'],
            'frequency'      => (string) $settings['frequency'],
            'frequency_label' => $freqLabels[(string) $settings['frequency']] ?? 'Manual',
            'sync_products'  => (bool) $settings['sync_products'],
            'sync_stock'     => (bool) $settings['sync_stock'],
            'sync_orders'    => (bool) $settings['sync_orders'],
            'sync_price'     => (bool) $settings['sync_price'],
            'last_sync'      => $settings['last_sync'],
            'last_sync_label' => $lastSyncLabel,
        ],
        'generated_at'         => now_wib_iso(),
    ];
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$action = trim((string) ($_GET['action'] ?? 'overview'));
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($action === 'overview' && $method === 'GET') {
    $shouldLog = ($_GET['log'] ?? '') === '1';
    $overview = build_overview($settingsPath, $logsPath);
    if ($shouldLog) {
        if ($overview['connected']) {
            append_log(
                $logsPath,
                'Refresh status koneksi',
                "InventaPro terhubung • {$overview['stats']['mapped_count']} SKU terpetakan, {$overview['stats']['mismatch_count']} selisih stok",
                'Berhasil'
            );
        } else {
            append_log(
                $logsPath,
                'Koneksi gudang terputus',
                (string) ($overview['warehouse_error'] ?: 'Pastikan server inventory-app aktif di port 3000'),
                'Gagal'
            );
        }
        $overview['logs'] = read_json_file($logsPath, []);
    }
    respond(200, $overview);
}

if ($action === 'sync_all' && $method === 'POST') {
    $settings = load_settings($settingsPath);
    $body = read_json_body();
    $syncStock = array_key_exists('sync_stock', $body) ? (bool) $body['sync_stock'] : (bool) $settings['sync_stock'];
    $syncPrice = array_key_exists('sync_price', $body) ? (bool) $body['sync_price'] : (bool) $settings['sync_price'];

    $res = warehouse_api('sync_products', 'POST', [
        'sync_stock' => $syncStock,
        'sync_price' => $syncPrice,
    ]);

    if (empty($res['ok'])) {
        $err = (string) ($res['error'] ?? 'Sinkronisasi massal gagal');
        append_log($logsPath, 'Sinkronisasi massal gagal', $err, 'Gagal');
        respond(($res['status'] >= 400 && $res['status'] <= 599) ? $res['status'] : 502, [
            'ok'       => false,
            'error'    => $err,
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    $data = is_array($res['data']) ? $res['data'] : [];
    $updatedCount = (int) ($data['updated_count'] ?? 0);
    $skippedCount = (int) ($data['skipped_count'] ?? 0);
    $settings['last_sync'] = (string) ($data['synced_at'] ?? now_wib_iso());
    write_json_file($settingsPath, $settings);

    append_log(
        $logsPath,
        'Sinkronisasi massal selesai',
        "$updatedCount SKU diperbarui dari gudang, $skippedCount SKU khusus gudang dilewati",
        'Berhasil'
    );

    respond(200, [
        'ok'       => true,
        'message'  => "$updatedCount SKU berhasil disinkronkan dari InventaPro.",
        'result'   => $data,
        'overview' => build_overview($settingsPath, $logsPath),
    ]);
}

if ($action === 'sync_single' && $method === 'POST') {
    $body = read_json_body();
    $sku = trim((string) ($body['sku'] ?? ''));
    if ($sku === '') {
        respond(400, ['ok' => false, 'error' => 'SKU wajib diisi']);
    }

    $whRes = warehouse_api('products', 'GET', null, ['sku' => $sku]);
    if (empty($whRes['ok'])) {
        $err = (string) ($whRes['error'] ?? "Gagal mengambil SKU $sku dari gudang");
        append_log($logsPath, 'Sinkronisasi SKU gagal', "$sku — $err", 'Gagal');
        respond(502, [
            'ok'       => false,
            'error'    => $err,
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    $whProduct = null;
    foreach (extract_list_data($whRes) as $candidate) {
        if (is_array($candidate) && trim((string) ($candidate['sku'] ?? '')) === $sku) {
            $whProduct = $candidate;
            break;
        }
    }

    if ($whProduct === null) {
        append_log($logsPath, 'SKU tidak ada di gudang', "SKU $sku hanya terdaftar di storefront E-Commerce", 'Peringatan');
        respond(404, [
            'ok'       => false,
            'error'    => "SKU $sku tidak terdaftar di InventaPro.",
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    $whStock = (int) round((float) ($whProduct['stock'] ?? 0));
    $ecOldRes = ec_supabase('GET', 'products?select=stock&sku=eq.' . rawurlencode($sku) . '&limit=1');
    $oldStock = (!empty($ecOldRes['ok']) && is_array($ecOldRes['data']) && isset($ecOldRes['data'][0]['stock']))
        ? (int) round((float) $ecOldRes['data'][0]['stock'])
        : null;

    $settings = load_settings($settingsPath);
    $patch = [
        'stock'           => $whStock,
        'inventory_stock' => $whStock,
        'sync_status'     => 'Sinkron',
    ];
    if (!empty($settings['sync_price'])) {
        foreach (['price', 'sell_price', 'selling_price'] as $pk) {
            if (array_key_exists($pk, $whProduct) && $whProduct[$pk] !== null) {
                $patch['price'] = (int) round((float) $whProduct[$pk]);
                break;
            }
        }
    }

    $patchRes = ec_supabase('PATCH', 'products?sku=eq.' . rawurlencode($sku), $patch, ['Prefer: return=representation']);
    if (empty($patchRes['ok'])) {
        $err = (string) ($patchRes['error'] ?? "Gagal update stok $sku di Supabase E-Commerce");
        append_log($logsPath, 'Update stok E-Commerce gagal', "$sku — $err", 'Gagal');
        respond(502, [
            'ok'       => false,
            'error'    => $err,
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    $settings['last_sync'] = now_wib_iso();
    write_json_file($settingsPath, $settings);

    $detail = $oldStock !== null
        ? "SKU $sku diperbarui dari $oldStock menjadi $whStock (master gudang)"
        : "SKU $sku disamakan ke $whStock (master gudang)";
    append_log($logsPath, 'Stok diperbarui', $detail, 'Berhasil');

    respond(200, [
        'ok'       => true,
        'message'  => $detail,
        'overview' => build_overview($settingsPath, $logsPath),
    ]);
}

if ($action === 'push_order' && $method === 'POST') {
    $body = read_json_body();
    $orderCode = trim((string) ($body['order_code'] ?? ''));
    if ($orderCode === '') {
        respond(400, ['ok' => false, 'error' => 'order_code wajib diisi']);
    }

    $ordRes = ec_supabase('GET', 'orders?select=*&order_code=eq.' . rawurlencode($orderCode) . '&limit=1');
    if (empty($ordRes['ok']) || !is_array($ordRes['data']) || count($ordRes['data']) === 0) {
        respond(404, ['ok' => false, 'error' => "Order #$orderCode tidak ditemukan di Supabase E-Commerce"]);
    }

    $order = $ordRes['data'][0];
    $oid = (string) ($order['id'] ?? '');
    $itemsRes = ec_supabase('GET', 'order_items?select=*&order_id=eq.' . rawurlencode($oid));
    if (empty($itemsRes['ok']) || !is_array($itemsRes['data']) || count($itemsRes['data']) === 0) {
        respond(400, ['ok' => false, 'error' => "Item pesanan #$orderCode kosong atau gagal dibaca"]);
    }

    $itemsPayload = [];
    foreach ($itemsRes['data'] as $it) {
        $sku = trim((string) ($it['sku'] ?? ''));
        $qty = (int) ($it['quantity'] ?? $it['qty'] ?? 1);
        if ($sku !== '' && $qty > 0) {
            $itemsPayload[] = ['sku' => $sku, 'quantity' => $qty];
        }
    }

    if (count($itemsPayload) === 0) {
        respond(400, ['ok' => false, 'error' => "Tidak ada SKU valid pada order #$orderCode"]);
    }

    $whRes = warehouse_api('create_order', 'POST', [
        'order_code'    => $orderCode,
        'customer_name' => (string) ($order['customer_name'] ?? 'Pelanggan'),
        'items'         => $itemsPayload,
    ]);

    if (empty($whRes['ok'])) {
        $err = (string) ($whRes['error'] ?? "Gagal mengirim order #$orderCode ke gudang");
        if ($whRes['status'] >= 400 && $whRes['status'] < 500) {
            ec_supabase('PATCH', 'orders?order_code=eq.' . rawurlencode($orderCode), ['sync_status' => 'Gagal Sinkronisasi']);
        }
        append_log($logsPath, 'Kirim pesanan gagal', "Order #$orderCode — $err", 'Gagal');
        respond(($whRes['status'] >= 400 && $whRes['status'] <= 599) ? $whRes['status'] : 502, [
            'ok'       => false,
            'error'    => $err,
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    ec_supabase('PATCH', 'orders?order_code=eq.' . rawurlencode($orderCode), ['sync_status' => 'Tersinkronisasi']);
    append_log($logsPath, 'Pesanan dikirim ke gudang', "Order #$orderCode berhasil dibuat di InventaPro dan stok diperbarui", 'Berhasil');

    respond(200, [
        'ok'       => true,
        'message'  => "Order #$orderCode berhasil dikirim ke InventaPro.",
        'overview' => build_overview($settingsPath, $logsPath),
    ]);
}

if ($action === 'pull_order_status' && $method === 'POST') {
    $body = read_json_body();
    $orderCode = trim((string) ($body['order_code'] ?? ''));
    if ($orderCode === '') {
        respond(400, ['ok' => false, 'error' => 'order_code wajib diisi']);
    }

    $whRes = warehouse_api('order_status', 'GET', null, ['code' => $orderCode]);
    if (empty($whRes['ok'])) {
        $err = $whRes['status'] === 404
            ? "Order #$orderCode belum terdaftar di InventaPro (kemungkinan data historis storefront)."
            : (string) ($whRes['error'] ?? 'Gagal mengecek status di gudang');
        append_log($logsPath, 'Cek status order', $err, 'Peringatan');
        respond(($whRes['status'] >= 400 && $whRes['status'] <= 599) ? $whRes['status'] : 502, [
            'ok'       => false,
            'error'    => $err,
            'overview' => build_overview($settingsPath, $logsPath),
        ]);
    }

    $ecStatus = (string) ($whRes['data']['data']['ecommerce_status'] ?? $whRes['data']['ecommerce_status'] ?? '');
    if ($ecStatus !== '') {
        ec_supabase('PATCH', 'orders?order_code=eq.' . rawurlencode($orderCode), [
            'status'      => $ecStatus,
            'sync_status' => 'Tersinkronisasi',
        ]);
    }

    $msg = $ecStatus !== ''
        ? "Status order #$orderCode disinkronkan menjadi '$ecStatus'."
        : "Order #$orderCode ditemukan di InventaPro.";
    append_log($logsPath, 'Status order diperbarui', $msg, 'Berhasil');

    respond(200, [
        'ok'       => true,
        'message'  => $msg,
        'overview' => build_overview($settingsPath, $logsPath),
    ]);
}

if ($action === 'save_settings' && $method === 'POST') {
    $settings = load_settings($settingsPath);
    $body = read_json_body();

    if (isset($body['store_id']) && trim((string) $body['store_id']) !== '') {
        $settings['store_id'] = trim((string) $body['store_id']);
    }
    $allowedFreq = ['realtime', '15m', '1h', 'manual'];
    if (isset($body['frequency']) && in_array((string) $body['frequency'], $allowedFreq, true)) {
        $settings['frequency'] = (string) $body['frequency'];
    }
    foreach (['sync_products', 'sync_stock', 'sync_orders', 'sync_price'] as $flag) {
        if (array_key_exists($flag, $body)) {
            $settings[$flag] = (bool) $body[$flag];
        }
    }

    write_json_file($settingsPath, $settings);
    append_log($logsPath, 'Konfigurasi diperbarui', "Store ID: {$settings['store_id']} • sync_price: " . ($settings['sync_price'] ? 'ON' : 'OFF'), 'Berhasil');

    respond(200, [
        'ok'       => true,
        'message'  => 'Pengaturan integrasi berhasil disimpan.',
        'overview' => build_overview($settingsPath, $logsPath),
    ]);
}

respond(400, ['ok' => false, 'error' => 'Action atau HTTP method tidak valid']);