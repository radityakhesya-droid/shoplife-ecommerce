<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/auth.php';

$action = strtolower(trim((string) ($_GET['action'] ?? '')));
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($action === 'me' && $method === 'GET') {
    echo json_encode(['ok' => true, 'user' => current_user()]);
    exit;
}

if ($action === 'logout' && $method === 'POST') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    echo json_encode(['ok' => true, 'message' => 'Berhasil logout.']);
    exit;
}

$raw = file_get_contents('php://input');
$body = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : [];
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Payload JSON tidak valid.']);
    exit;
}

if ($action === 'login' && $method === 'POST') {
    $email = trim((string) ($body['email'] ?? ''));
    $pass  = (string) ($body['password'] ?? '');
    if ($email === '' || $pass === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Email dan password wajib diisi.']);
        exit;
    }

    $res = shoplife_supabase_auth('POST', 'token?grant_type=password', [
        'email'    => $email,
        'password' => $pass,
    ]);

    if (empty($res['ok']) || empty($res['data']['user']['id'])) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => $res['error'] ?: 'Email atau password salah.']);
        exit;
    }

    $authUser = $res['data']['user'];
    $profile = fetch_user_profile(
        (string) $authUser['id'],
        (string) ($authUser['email'] ?? $email),
        (string) ($authUser['user_metadata']['full_name'] ?? '')
    );

    session_regenerate_id(true);
    $_SESSION['shoplife_user'] = $profile;
    $_SESSION['shoplife_access_token'] = (string) ($res['data']['access_token'] ?? '');

    echo json_encode(['ok' => true, 'user' => $profile]);
    exit;
}

if ($action === 'register' && $method === 'POST') {
    $name  = trim((string) ($body['full_name'] ?? ''));
    $email = trim((string) ($body['email'] ?? ''));
    $pass  = (string) ($body['password'] ?? '');

    if ($name === '' || $email === '' || strlen($pass) < 6) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nama, email valid, dan password minimal 6 karakter wajib diisi.']);
        exit;
    }

    $res = shoplife_supabase_auth('POST', 'signup', [
        'email'    => $email,
        'password' => $pass,
        'data'     => ['full_name' => $name],
    ]);

    if (empty($res['ok'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => $res['error'] ?: 'Registrasi gagal.']);
        exit;
    }

    $authUser = $res['data']['user'] ?? $res['data'] ?? [];
    if (!empty($res['data']['access_token']) && !empty($authUser['id'])) {
        $profile = fetch_user_profile((string) $authUser['id'], $email, $name);
        session_regenerate_id(true);
        $_SESSION['shoplife_user'] = $profile;
        $_SESSION['shoplife_access_token'] = (string) $res['data']['access_token'];
        echo json_encode(['ok' => true, 'auto_login' => true, 'user' => $profile]);
        exit;
    }

    echo json_encode([
        'ok'         => true,
        'auto_login' => false,
        'message'    => 'Akun berhasil dibuat! Silakan cek email untuk konfirmasi (jika aktif di Supabase), lalu login.',
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Action tidak valid.']);