<?php
$ecSupabaseConfig = __DIR__ . '/../config/supabase.php';
if (is_file($ecSupabaseConfig)) {
    require_once $ecSupabaseConfig;
}

$settingsFile = __DIR__ . '/../storage/integration_settings.json';
$savedSettings = [];
if (is_file($settingsFile)) {
    $decoded = json_decode((string) file_get_contents($settingsFile), true);
    if (is_array($decoded)) {
        $savedSettings = $decoded;
    }
}

$rawToken = function_exists('ec_env') ? ec_env('INTEGRATION_API_TOKEN') : '';
$maskedToken = $rawToken !== ''
    ? (strlen($rawToken) > 8 ? substr($rawToken, 0, 6) . '••••••••••••' . substr($rawToken, -4) : str_repeat('•', strlen($rawToken)))
    : 'Belum dikonfigurasi';

$inventoryConfig = [
    'status'                    => 'Memeriksa...',
    'system_name'               => 'InventaPro Warehouse OS',
    'api_url'                   => function_exists('ec_env') && ec_env('WAREHOUSE_API_URL') !== ''
        ? ec_env('WAREHOUSE_API_URL')
        : 'http://localhost:3000/api/sync_ecommerce.php',
    'api_key_masked'            => $maskedToken,
    'store_id'                  => (string) ($savedSettings['store_id'] ?? 'STR-SHOPLIFE-ID01'),
    'frequency'                 => (string) ($savedSettings['frequency'] ?? '15m'),
    'sync_products'             => array_key_exists('sync_products', $savedSettings) ? (bool) $savedSettings['sync_products'] : true,
    'sync_stock'                => array_key_exists('sync_stock', $savedSettings) ? (bool) $savedSettings['sync_stock'] : true,
    'sync_orders'               => array_key_exists('sync_orders', $savedSettings) ? (bool) $savedSettings['sync_orders'] : true,
    'sync_price'                => array_key_exists('sync_price', $savedSettings) ? (bool) $savedSettings['sync_price'] : false,
    'last_sync'                 => !empty($savedSettings['last_sync']) ? (string) $savedSettings['last_sync'] : 'Belum pernah',
    'total_integrated_products' => isset($products) && is_array($products) ? count($products) : 12,
    'total_sku'                 => isset($products) && is_array($products) ? count($products) : 12,
    'synced_stock_rate'         => '-',
];