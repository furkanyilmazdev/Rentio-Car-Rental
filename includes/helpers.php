<?php
// Ortak yardımcılar: oturum, CSRF koruması ve güvenli çıktı.

date_default_timezone_set('Europe/Istanbul');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** HTML çıktısını güvenli hale getirir (XSS koruması). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Oturuma bağlı CSRF anahtarı üretir / döndürür. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Araç görselinin yolunu döndürür. */
function car_image_url(?string $file): string
{
    return 'assets/uploads/' . ($file ?: 'default.jpg');
}

/** assets/360/{id}/ klasöründeki 360° kareleri sıralı olarak döndürür. */
function car_360_frames(int $carId): array
{
    $dir = __DIR__ . '/../assets/360/' . $carId;
    if (!is_dir($dir)) {
        return [];
    }
    $files = glob($dir . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
    natsort($files);
    return array_values(array_map(
        fn($f) => 'assets/360/' . $carId . '/' . rawurlencode(basename($f)),
        $files
    ));
}
