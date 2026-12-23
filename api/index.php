<?php
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uriPath = ($uriPath === '/' || $uriPath === '') ? '/index.php' : $uriPath;

// Arahkan request ke file PHP asli di root atau folder api/
$targetFile = realpath(__DIR__ . '/..' . $uriPath);
$rootDir    = realpath(__DIR__ . '/..');

if ($targetFile && str_starts_with($targetFile, $rootDir) && is_file($targetFile) && pathinfo($targetFile, PATHINFO_EXTENSION) === 'php') {
    chdir(dirname($targetFile));
    require $targetFile;
    exit;
}

http_response_code(404);
echo '404 — Halaman tidak ditemukan.';