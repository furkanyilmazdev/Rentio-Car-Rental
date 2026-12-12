<?php
// Hata ayıklama: Sorun yaşarsan hatayı görmek için burayı 1 yapabilirsin
ini_set('display_errors', 0); 

// Yerel geliştirme: localhost, localhost:8000, 127.0.0.1 vb.
$host_header = $_SERVER['HTTP_HOST'] ?? 'localhost';
$is_local = (bool) preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/', $host_header);

if ($is_local) {
    // SENİN BİLGİSAYARIN (Localhost) AYARLARI
    $host = 'localhost';
    $db   = 'rentacar_db'; // Localdeki veritabanı adın
    $user = 'root';        // Genelde root olur
    $pass = '';            // Genelde boş olur
} else {
    // OKUL SUNUCUSU AYARLARI
    $host = 'localhost';
    $db   = 'db_821620231020';
    $user = '821620231020';
    $pass = 'YOUR_PASSWORD_HERE';
}

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Bağlantı hatası varsa siteyi bozmadan durdurur
     die("Veritabanı bağlantısı kurulamadı. Lütfen ayarları kontrol edin.");
}
?>