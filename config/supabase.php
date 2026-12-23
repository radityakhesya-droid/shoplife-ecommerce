<?php
declare(strict_types=1);

function load_env_file(string $path): array
{
    if (!is_file($path)) {
        return [];
    }

    $vars = [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    foreach ($lines as $i => $line) {
        if ($i === 0) {
            $line = preg_replace('/^\xEF\xBB\xBF/', '', $line) ?? $line;
        }
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val);
        if (strlen($val) >= 2 && (
            ($val[0] === '"' && $val[strlen($val) - 1] === '"') ||
            ($val[0] === "'" && $val[strlen($val) - 1] === "'")
        )) {
            $val = substr($val, 1, -1);
        }
        $vars[$key] = $val;
    }

    return $vars;
}

$GLOBALS['EC_ENV'] = load_env_file(__DIR__ . '/../.env');

function ec_env(string $key, string $default = ''): string
{
    if (isset($GLOBALS['EC_ENV'][$key]) && $GLOBALS['EC_ENV'][$key] !== '') {
        return trim((string) $GLOBALS['EC_ENV'][$key]);
    }
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return trim($val);
    }
    if (!empty($_ENV[$key])) {
        return trim((string) $_ENV[$key]);
    }
    if (!empty($_SERVER[$key])) {
        return trim((string) $_SERVER[$key]);
    }
    return $default;
}

function ec_supabase(string $method, string $path, ?array $body = null, array $extraHeaders = []): array
{
    $url = rtrim(ec_env('SUPABASE_URL'), '/');
    $key = ec_env('SUPABASE_KEY');
    if ($url === '' || $key === '') {
        return ['ok' => false, 'status' => 500, 'data' => null, 'error' => 'SUPABASE_URL atau SUPABASE_KEY belum diisi di .env'];
    }

    $headers = array_merge([
        'apikey: ' . $key,
        'Authorization: Bearer ' . $key,
        'Content-Type: application/json',
        'Accept: application/json',
    ], $extraHeaders);

    return http_json_request($method, $url . '/rest/v1/' . ltrim($path, '/'), $headers, $body);
}

function warehouse_api(string $action, string $method = 'GET', ?array $body = null, array $query = []): array
{
    $base = ec_env('WAREHOUSE_API_URL');
    $token = ec_env('INTEGRATION_API_TOKEN');
    if ($base === '' || $token === '') {
        return ['ok' => false, 'status' => 500, 'data' => null, 'error' => 'WAREHOUSE_API_URL atau INTEGRATION_API_TOKEN belum diisi di .env'];
    }

    $params = array_merge(['action' => $action], $query);
    $url = $base . (str_contains($base, '?') ? '&' : '?') . http_build_query($params);

    $headers = [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    return http_json_request($method, $url, $headers, $body);
}

function http_json_request(string $method, string $url, array $headers, ?array $body = null): array
{
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_USERAGENT      => 'ShoplyStudioPHP/1.0',
        CURLOPT_TIMEOUT        => 20,
    ];
    if ($body !== null) {
        $opts[CURLOPT_POSTFIELDS] = json_encode($body, JSON_UNESCAPED_UNICODE);
    }
    curl_setopt_array($ch, $opts);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $err = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno !== 0) {
        return ['ok' => false, 'status' => 0, 'data' => null, 'error' => "cURL error ($errno): $err"];
    }

    $decoded = $raw !== '' && $raw !== false ? json_decode((string) $raw, true) : null;
    $ok = $status >= 200 && $status < 300;

    return [
        'ok'     => $ok,
        'status' => $status,
        'data'   => $decoded ?? $raw,
        'error'  => $ok ? null : (is_array($decoded) ? ($decoded['message'] ?? $decoded['error'] ?? (string) $raw) : (string) $raw),
    ];
}