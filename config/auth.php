<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/supabase.php';

function shoplife_supabase_auth(string $method, string $endpoint, ?array $body = null, ?string $userToken = null): array
{
    $baseUrl = rtrim(ec_env('SUPABASE_URL'), '/');
    $apiKey  = ec_env('SUPABASE_KEY');
    if ($baseUrl === '' || $apiKey === '') {
        return ['ok' => false, 'status' => 500, 'error' => 'SUPABASE_URL / SUPABASE_KEY belum dikonfigurasi di .env'];
    }

    $url = $baseUrl . '/auth/v1/' . ltrim($endpoint, '/');
    $headers = [
        'apikey: ' . $apiKey,
        'Authorization: Bearer ' . ($userToken ?: $apiKey),
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 20,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE));
    }

    $raw = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        return ['ok' => false, 'status' => 0, 'error' => $curlErr ?: 'Gagal terhubung ke Supabase Auth'];
    }

    $decoded = json_decode($raw, true);
    $ok = $status >= 200 && $status < 300;
    return [
        'ok'     => $ok,
        'status' => $status,
        'data'   => is_array($decoded) ? $decoded : null,
        'error'  => $ok ? null : (string) ($decoded['msg'] ?? $decoded['error_description'] ?? $decoded['error'] ?? $raw),
    ];
}

function current_user(): ?array
{
    return isset($_SESSION['shoplife_user']) && is_array($_SESSION['shoplife_user'])
        ? $_SESSION['shoplife_user']
        : null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && ($user['role'] ?? 'customer') === 'admin';
}

function fetch_user_profile(string $userId, string $fallbackEmail = '', string $fallbackName = ''): array
{
    $res = ec_supabase('GET', 'profiles?id=eq.' . rawurlencode($userId) . '&limit=1');
    if (!empty($res['ok']) && is_array($res['data']) && isset($res['data'][0])) {
        $p = $res['data'][0];
        return [
            'id'        => $userId,
            'email'     => (string) ($p['email'] ?? $fallbackEmail),
            'full_name' => (string) ($p['full_name'] ?? $fallbackName),
            'role'      => (string) ($p['role'] ?? 'customer'),
        ];
    }
    return [
        'id'        => $userId,
        'email'     => $fallbackEmail,
        'full_name' => $fallbackName ?: $fallbackEmail,
        'role'      => 'customer',
    ];
}

function require_auth(string $redirect = 'login.php'): array
{
    $user = current_user();
    if ($user === null) {
        header('Location: ' . $redirect . '?next=' . urlencode($_SERVER['REQUEST_URI'] ?? 'index.php'));
        exit;
    }
    return $user;
}

function require_admin(string $redirect = 'login.php'): array
{
    $user = require_auth($redirect);
    if (($user['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Akses Ditolak</title></head><body style="font-family:sans-serif;text-align:center;padding:60px;">';
        echo '<h2>403 — Akses Khusus Admin</h2><p>Akun kamu (<strong>' . htmlspecialchars((string) $user['email']) . '</strong>) tidak memiliki izin untuk membuka halaman ini.</p>';
        echo '<a href="index.php">Kembali ke Beranda</a></body></html>';
        exit;
    }
    return $user;
}