<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/supabase.php';

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Gunakan method POST']);
    exit;
}

$raw = file_get_contents('php://input');
$body = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : null;
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Body JSON tidak valid']);
    exit;
}

$name     = trim((string) ($body['customer_name'] ?? ''));
$phone    = trim((string) ($body['customer_phone'] ?? ''));
$address  = trim((string) ($body['shipping_address'] ?? ''));
$city     = trim((string) ($body['city'] ?? ''));
$district = trim((string) ($body['district'] ?? ''));
$postal   = trim((string) ($body['postal_code'] ?? ''));
$note     = trim((string) ($body['order_note'] ?? ''));
$shipping = trim((string) ($body['shipping_method'] ?? 'Reguler'));
$payment  = trim((string) ($body['payment_method'] ?? 'Virtual Account'));
$voucher  = trim((string) ($body['voucher_code'] ?? ''));
$items    = is_array($body['items'] ?? null) ? $body['items'] : [];

$subtotal      = (int) round((float) ($body['subtotal'] ?? 0));
$shippingCost  = (int) round((float) ($body['shipping_cost'] ?? 0));
$discount      = (int) round((float) ($body['discount_amount'] ?? 0));
$totalAmount   = (int) round((float) ($body['total_amount'] ?? max(0, $subtotal - $discount + $shippingCost)));

if ($name === '' || $phone === '' || $address === '' || $city === '' || $district === '' || $postal === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Mohon lengkapi seluruh kolom alamat penerima yang bertanda *.']);
    exit;
}

if (count($items) === 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Keranjang masih kosong.']);
    exit;
}

$orderCode = 'SHP-' . random_int(100000, 999999);
$nowIso = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('c');

$orderPayload = [
    'order_code'       => $orderCode,
    'customer_name'    => $name,
    'customer_phone'   => $phone,
    'shipping_address' => $address,
    'district'         => $district,
    'city'             => $city,
    'postal_code'      => $postal,
    'order_note'       => $note !== '' ? $note : null,
    'shipping_method'  => $shipping,
    'shipping_cost'    => $shippingCost,
    'payment_method'   => $payment,
    'voucher_code'     => $voucher !== '' ? $voucher : null,
    'subtotal'         => $subtotal,
    'discount_amount'  => $discount,
    'total_amount'     => $totalAmount,
    'status'           => 'Menunggu Pembayaran',
    'sync_status'      => 'Pesanan Baru',
    'order_date'       => $nowIso,
];

$ordRes = ec_supabase('POST', 'orders', $orderPayload, ['Prefer: return=representation']);
if (empty($ordRes['ok']) || !is_array($ordRes['data']) || !isset($ordRes['data'][0]['id'])) {
    http_response_code(502);
    echo json_encode([
        'ok'    => false,
        'error' => 'Gagal menyimpan pesanan ke Supabase E-Commerce: ' . ($ordRes['error'] ?? 'Respons tidak dikenal'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$orderRow = $ordRes['data'][0];
$orderDbId = (string) $orderRow['id'];

$whItems = [];
foreach ($items as $it) {
    $sku = trim((string) ($it['sku'] ?? ''));
    $qty = max(1, (int) ($it['qty'] ?? $it['quantity'] ?? 1));
    $unitPrice = (int) round((float) ($it['price'] ?? 0));
    $itemName = trim((string) ($it['name'] ?? $sku));
    $pid = isset($it['id']) && (int) $it['id'] > 0 ? (int) $it['id'] : null;

    if ($sku !== '') {
        $whItems[] = ['sku' => $sku, 'quantity' => $qty];
    }

    $itemPayload = [
        'order_id'     => $orderDbId,
        'product_id'   => $pid,
        'sku'          => $sku,
        'product_name' => $itemName,
        'quantity'     => $qty,
        'unit_price'   => $unitPrice,
        'subtotal'     => $unitPrice * $qty,
    ];
    ec_supabase('POST', 'order_items', $itemPayload);
}

// Kirim otomatis ke InventaPro
$syncStatus = 'Menunggu Sinkronisasi';
$whMessage = '';
$whRes = warehouse_api('create_order', 'POST', [
    'order_code'    => $orderCode,
    'customer_name' => $name,
    'items'         => $whItems,
]);

if (!empty($whRes['ok'])) {
    $syncStatus = 'Tersinkronisasi';
    $whMessage = 'Pesanan otomatis tersinkronisasi dan stok gudang telah diperbarui.';
} else {
    $syncStatus = ($whRes['status'] >= 400 && $whRes['status'] < 500) ? 'Gagal Sinkronisasi' : 'Menunggu Sinkronisasi';
    $whMessage = (string) ($whRes['error'] ?? 'Server gudang belum merespons, silakan sync ulang dari halaman Integrasi.');
}

ec_supabase('PATCH', 'orders?order_code=eq.' . rawurlencode($orderCode), [
    'sync_status' => $syncStatus,
]);

// Catat ke log Integrasi
$logsPath = __DIR__ . '/../storage/integration_logs.json';
if (is_dir(dirname($logsPath))) {
    $logs = is_file($logsPath) ? (json_decode((string) file_get_contents($logsPath), true) ?: []) : [];
    array_unshift($logs, [
        'time'     => (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('H:i:s'),
        'at'       => $nowIso,
        'activity' => $syncStatus === 'Tersinkronisasi' ? 'Checkout tersinkronisasi ke gudang' : 'Checkout menunggu sinkronisasi',
        'detail'   => "Order #$orderCode ($name) — $whMessage",
        'status'   => $syncStatus === 'Tersinkronisasi' ? 'Berhasil' : ($syncStatus === 'Gagal Sinkronisasi' ? 'Gagal' : 'Peringatan'),
    ]);
    file_put_contents($logsPath, json_encode(array_slice($logs, 0, 50), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

echo json_encode([
    'ok'          => true,
    'order_code'  => $orderCode,
    'total'       => $totalAmount,
    'sync_status' => $syncStatus,
    'message'     => $whMessage,
], JSON_UNESCAPED_UNICODE);