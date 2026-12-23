<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/supabase.php';

$action = trim((string) ($_GET['action'] ?? ''));
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$allowed = [
    'health'        => 'GET',
    'products'      => 'GET',
    'order_status'  => 'GET',
    'sync_products' => 'POST',
    'create_order'  => 'POST',
    'update_status' => 'PATCH',
];

if (!isset($allowed[$action])) {
    http_response_code(400);
    echo json_encode(['error' => 'Action tidak valid'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method !== $allowed[$action]) {
    http_response_code(405);
    echo json_encode(['error' => "Gunakan method {$allowed[$action]} untuk action=$action"], JSON_UNESCAPED_UNICODE);
    exit;
}

$query = [];
foreach (['code', 'sku'] as $param) {
    if (isset($_GET[$param]) && trim((string) $_GET[$param]) !== '') {
        $query[$param] = trim((string) $_GET[$param]);
    }
}

$body = null;
if ($method === 'POST' || $method === 'PATCH') {
    $raw = file_get_contents('php://input');
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            http_response_code(400);
            echo json_encode(['error' => 'Body JSON tidak valid'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $body = $decoded;
    } else {
        $body = [];
    }
}

$res = warehouse_api($action, $method, $body, $query);
$status = ($res['status'] >= 100 && $res['status'] <= 599) ? $res['status'] : 502;
http_response_code($status);

if (is_array($res['data'])) {
    echo json_encode($res['data'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'error' => $res['error'] ?? 'Respons tidak dikenal dari API gudang',
    ], JSON_UNESCAPED_UNICODE);
}